param(
    [string]$CourseShortName = 'CBT-DEMO-2026',
    [string]$CourseFullName = 'Demo Ujian CBT 2026',
    [bool]$LinkAdminDemo = $true
)

$ErrorActionPreference = 'Stop'

function Get-EnvValue {
    param(
        [string]$Name,
        [string]$DefaultValue
    )

    $fromProcess = [Environment]::GetEnvironmentVariable($Name)
    if ($fromProcess) {
        return $fromProcess
    }

    $repoRoot = Split-Path -Parent $PSScriptRoot
    $envFile = Join-Path $repoRoot '.env'
    if (Test-Path $envFile) {
        $match = Select-String -Path $envFile -Pattern "^${Name}=(.*)$" -SimpleMatch:$false -ErrorAction SilentlyContinue
        if ($match) {
            return $match.Matches[0].Groups[1].Value.Trim()
        }
    }

    return $DefaultValue
}

function Wait-ForComposeService {
    param(
        [string]$ServiceName,
        [int]$TimeoutSeconds = 120
    )

    $deadline = (Get-Date).AddSeconds($TimeoutSeconds)
    do {
        $containerId = docker compose ps -q $ServiceName
        if ($containerId) {
            $status = docker inspect -f '{{if .State.Health}}{{.State.Health.Status}}{{else}}{{.State.Status}}{{end}}' $containerId 2>$null
            if ($status -eq 'healthy' -or $status -eq 'running') {
                return
            }
        }

        Start-Sleep -Seconds 2
    }
    while ((Get-Date) -lt $deadline)

    throw "Service '$ServiceName' belum siap dalam ${TimeoutSeconds} detik."
}

function Invoke-ComposePhp {
    param(
        [string]$ServiceName,
        [string[]]$Arguments
    )

    $output = & docker compose exec -T $ServiceName php @Arguments 2>&1
    if ($LASTEXITCODE -ne 0) {
        $message = ($output | Out-String).Trim()
        if (-not $message) {
            $message = "Perintah php di service '$ServiceName' gagal dengan exit code $LASTEXITCODE."
        }

        throw $message
    }

    return $output
}

function Test-MoodleInstalled {
    $probe = Invoke-ComposePhp -ServiceName 'moodle-web' -Arguments @(
        '-r',
        "define('CLI_SCRIPT', true); require '/var/www/moodle/config.php'; global `$DB; `$installed = `$DB->get_manager()->table_exists('config') && get_config(null, 'version'); echo `$installed ? '1' : '0';"
    )

    return ($probe | Out-String).Trim() -eq '1'
}

function Invoke-MariadbSql {
    param(
        [string]$Sql
    )

    $dbName = Get-EnvValue -Name 'CBTADMIN_DB_NAME' -DefaultValue 'cbtadmin'
    $rootPassword = Get-EnvValue -Name 'CBTADMIN_ROOT_PASSWORD' -DefaultValue 'root_change_me'
    docker compose exec -T cbtadmin-db mariadb -uroot "-p$rootPassword" $dbName -e $Sql | Out-Null
}

$repoRoot = Split-Path -Parent $PSScriptRoot
$lanIp = & "$PSScriptRoot\get-lan-ip.ps1"
$proxyPort = [int](Get-EnvValue -Name 'PROXY_PORT' -DefaultValue '80')
$portSuffix = if ($proxyPort -eq 80) { '' } else { ":$proxyPort" }
$siteUrl = "http://$lanIp$portSuffix"

Push-Location $repoRoot
try {
    docker compose up -d moodle-db redis moodle-web cbtadmin-db cbtadmin-web | Out-Null
    Wait-ForComposeService -ServiceName 'moodle-db'
    Wait-ForComposeService -ServiceName 'redis'
    Wait-ForComposeService -ServiceName 'moodle-web'
    Wait-ForComposeService -ServiceName 'cbtadmin-db'
    Wait-ForComposeService -ServiceName 'cbtadmin-web'

    if (-not (Test-MoodleInstalled)) {
        throw 'Moodle belum ter-install. Jalankan ops\\install-moodle.ps1 lebih dulu.'
    }

    Invoke-ComposePhp -ServiceName 'moodle-web' -Arguments @(
        '/var/www/moodle/admin/cli/upgrade.php',
        '--non-interactive'
    ) | Out-Null

    $json = Invoke-ComposePhp -ServiceName 'moodle-web' -Arguments @(
        '/var/www/moodle/local/cbtbridge/cli/bootstrap_demo.php',
        "--course-shortname=$CourseShortName",
        "--course-fullname=$CourseFullName"
    ) | Out-String
    $payload = $json | ConvertFrom-Json
    if (-not $payload.success) {
        throw "Bootstrap demo Moodle gagal: $($payload.message)"
    }

    if ($LinkAdminDemo) {
        foreach ($quiz in $payload.result.quizzes) {
            $courseShort = ([string]$quiz.course_shortname).Replace("'", "''")
            $courseFull = ([string]$quiz.course_fullname).Replace("'", "''")
            $quizName = ([string]$quiz.quiz_name).Replace("'", "''")
            $sessionCode = ([string]$quiz.session_code).Replace("'", "''")
            $sql = @"
UPDATE exam_sessions
SET moodle_course_id = $($quiz.course_id),
    moodle_quiz_id = $($quiz.quiz_id),
    moodle_course_shortname = '$courseShort',
    moodle_course_fullname = '$courseFull',
    moodle_quiz_name = '$quizName',
    updated_at = NOW()
WHERE code = '$sessionCode';
"@
            Invoke-MariadbSql -Sql $sql
        }

        $siteUrlEscaped = $siteUrl.Replace("'", "''")
        $settingSql = @"
INSERT INTO settings (setting_key, setting_value, updated_at)
VALUES ('moodle_base_url', '$siteUrlEscaped', NOW())
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = VALUES(updated_at);
"@
        Invoke-MariadbSql -Sql $settingSql

        $activeQuiz = $payload.result.quizzes | Where-Object { $_.session_code -eq 'DEMO-S1-LAB1' } | Select-Object -First 1
        if ($activeQuiz) {
            Invoke-ComposePhp -ServiceName 'moodle-web' -Arguments @(
                '/var/www/moodle/local/cbtbridge/cli/apply_quiz_access.php',
                "--quizid=$($activeQuiz.quiz_id)",
                '--token=DEMO26',
                '--lock=0'
            ) | Out-Null
        }

        $logSql = @"
INSERT INTO activity_logs (admin_user_id, action, description, created_at)
VALUES (NULL, 'system.moodle_bootstrap_demo', 'Bootstrap demo Moodle selesai dan mapping sesi demo diperbarui.', NOW());
"@
        Invoke-MariadbSql -Sql $logSql
    }
}
finally {
    Pop-Location
}

Write-Host "Demo Moodle berhasil dibootstrap di $siteUrl"
Write-Host 'Quiz demo siap dipakai untuk mapping sesi DEMO-S1-LAB1 dan DEMO-S2-LAB2.'
