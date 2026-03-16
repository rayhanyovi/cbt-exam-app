param()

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
        [int]$TimeoutSeconds = 90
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

function Invoke-ComposePhpScript {
    param(
        [string]$ServiceName,
        [string]$Script
    )

    $output = @"
<?php
$Script
"@ | docker compose exec -T $ServiceName php 2>&1

    if ($LASTEXITCODE -ne 0) {
        $message = ($output | Out-String).Trim()
        if (-not $message) {
            $message = "Perintah php stdin di service '$ServiceName' gagal dengan exit code $LASTEXITCODE."
        }

        throw $message
    }

    return $output
}

$repoRoot = Split-Path -Parent $PSScriptRoot
$dbName = Get-EnvValue -Name 'MOODLE_DBNAME' -DefaultValue 'dbformoodle'
$dbUser = Get-EnvValue -Name 'MOODLE_DBUSER' -DefaultValue 'moodledbuser'
$safeDbName = $dbName.Replace('"', '""')
$safeDbNameLiteral = $dbName.Replace("'", "''")
$safeDbUser = $dbUser.Replace('"', '""')
$terminateSql = "SELECT pg_terminate_backend(pid) FROM pg_stat_activity WHERE datname = '$safeDbNameLiteral' AND pid <> pg_backend_pid();"
$dropSql = "DROP DATABASE IF EXISTS `"$safeDbName`";"
$createSql = "CREATE DATABASE `"$safeDbName`" OWNER `"$safeDbUser`";"

Push-Location $repoRoot
try {
    docker compose up -d moodle-db redis moodle-web | Out-Null
    Wait-ForComposeService -ServiceName 'moodle-db'

    docker compose exec -T moodle-db psql -U $dbUser -d postgres -c $terminateSql | Out-Null
    docker compose exec -T moodle-db psql -U $dbUser -d postgres -c $dropSql | Out-Null
    docker compose exec -T moodle-db psql -U $dbUser -d postgres -c $createSql | Out-Null

    Invoke-ComposePhpScript -ServiceName 'moodle-web' -Script @'
$paths = array(
    '/home/ujian/www/moodledata/cache',
    '/home/ujian/www/moodledata/localcache',
    '/home/ujian/www/moodledata/muc',
    '/home/ujian/www/moodledata/temp',
);

$deleteTree = function($path) use (&$deleteTree) {
    if (!file_exists($path)) {
        return;
    }
    if (is_link($path) || is_file($path)) {
        @unlink($path);
        return;
    }
    $items = scandir($path);
    if (!is_array($items)) {
        return;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $deleteTree($path . DIRECTORY_SEPARATOR . $item);
    }
    @rmdir($path);
};

foreach ($paths as $path) {
    if (!is_dir($path)) {
        continue;
    }
    foreach (scandir($path) as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $deleteTree($path . DIRECTORY_SEPARATOR . $item);
    }
}

echo "runtime cache purged\n";
'@ | Out-Null

    docker compose restart moodle-web | Out-Null
    Wait-ForComposeService -ServiceName 'moodle-web'
}
finally {
    Pop-Location
}

Write-Host "Database Moodle '$dbName' sudah direset. Jalankan install script untuk bootstrap ulang."
