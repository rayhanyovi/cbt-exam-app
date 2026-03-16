param(
    [string]$SiteUrl,
    [string]$AdminUser = 'admin',
    [string]$AdminPassword = 'Admin123!Change',
    [string]$AdminEmail = 'admin@cbt.local',
    [string]$SiteFullName = 'Server CBT',
    [string]$SiteShortName = 'CBT',
    [switch]$ResetDatabase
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

function Invoke-ComposeShell {
    param(
        [string]$ServiceName,
        [string]$Command
    )

    $output = & docker compose exec -T $ServiceName sh -lc $Command 2>&1
    if ($LASTEXITCODE -ne 0) {
        $message = ($output | Out-String).Trim()
        if (-not $message) {
            $message = "Perintah shell di service '$ServiceName' gagal dengan exit code $LASTEXITCODE."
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

function Update-AdminSetting {
    param(
        [string]$Key,
        [string]$Value
    )

    $dbName = Get-EnvValue -Name 'CBTADMIN_DB_NAME' -DefaultValue 'cbtadmin'
    $rootPassword = Get-EnvValue -Name 'CBTADMIN_ROOT_PASSWORD' -DefaultValue 'root_change_me'
    $escapedValue = $Value.Replace('\', '\\').Replace("'", "''")
    $escapedKey = $Key.Replace("'", "''")
    $sql = "INSERT INTO settings (setting_key, setting_value, updated_at) VALUES ('$escapedKey', '$escapedValue', NOW()) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = VALUES(updated_at);"

    try {
        docker compose exec -T cbtadmin-db mariadb -uroot "-p$rootPassword" $dbName -e $sql | Out-Null
    }
    catch {
    }
}

$repoRoot = Split-Path -Parent $PSScriptRoot
$lanIp = & "$PSScriptRoot\get-lan-ip.ps1"
$proxyPort = [int](Get-EnvValue -Name 'PROXY_PORT' -DefaultValue '80')
$portSuffix = if ($proxyPort -eq 80) { '' } else { ":$proxyPort" }
if (-not $PSBoundParameters.ContainsKey('SiteUrl')) {
    $SiteUrl = "http://$lanIp$portSuffix"
}

Push-Location $repoRoot
try {
    if ($ResetDatabase) {
        Write-Host '[1/4] Reset database Moodle...'
        & "$PSScriptRoot\reset-moodle-db.ps1"
    }

    Write-Host '[2/4] Start service Moodle/PostgreSQL/Redis...'
    docker compose up -d moodle-db redis moodle-web | Out-Null
    Wait-ForComposeService -ServiceName 'moodle-db'
    Wait-ForComposeService -ServiceName 'redis'
    Wait-ForComposeService -ServiceName 'moodle-web'

    if (-not (Test-MoodleInstalled)) {
        Write-Host '[3/4] Install database Moodle via CLI...'
        Invoke-ComposeShell -ServiceName 'moodle-web' -Command @"
set -eu
cd /var/www/moodle
restore_config() {
    if [ -f config.preinstall-backup.php ] && [ ! -f config.php ]; then
        cp config.preinstall-backup.php config.php
    fi
}
trap restore_config EXIT
rm -f config.install-generated.php config.preinstall-backup.php
cp config.php config.preinstall-backup.php
rm -f config.php
php admin/cli/install.php --non-interactive --agree-license --lang=en --wwwroot='$SiteUrl' --dataroot='$(Get-EnvValue -Name 'MOODLE_DATAROOT' -DefaultValue '/home/ujian/www/moodledata')' --dbtype=pgsql --dbhost='$(Get-EnvValue -Name 'MOODLE_DBHOST' -DefaultValue 'moodle-db')' --dbport='$(Get-EnvValue -Name 'MOODLE_DBPORT' -DefaultValue '5432')' --dbname='$(Get-EnvValue -Name 'MOODLE_DBNAME' -DefaultValue 'dbformoodle')' --dbuser='$(Get-EnvValue -Name 'MOODLE_DBUSER' -DefaultValue 'moodledbuser')' --dbpass='$(Get-EnvValue -Name 'MOODLE_DBPASS' -DefaultValue 'moodledbpasswrd')' --prefix=mdl_ --adminuser='$AdminUser' --adminpass='$AdminPassword' --adminemail='$AdminEmail' --fullname='$SiteFullName' --shortname='$SiteShortName'
mv config.php config.install-generated.php
cp config.docker-template.php config.php
rm -f config.preinstall-backup.php
trap - EXIT
"@ | Out-Null
    }
    else {
        Write-Host '[3/4] Moodle sudah terdeteksi ter-install, lewati install_database.php.'
    }

    Write-Host '[4/4] Jalankan upgrade Moodle/plugin...'
    Invoke-ComposePhp -ServiceName 'moodle-web' -Arguments @(
        '/var/www/moodle/admin/cli/upgrade.php',
        '--non-interactive'
    ) | Out-Null

    Update-AdminSetting -Key 'moodle_base_url' -Value $SiteUrl
}
finally {
    Pop-Location
}

Write-Host "Moodle siap di $SiteUrl"
Write-Host "Admin Moodle: $AdminUser / $AdminPassword"
