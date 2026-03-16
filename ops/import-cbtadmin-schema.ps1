param(
    [Parameter(Mandatory = $true)]
    [string]$SchemaFile
)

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
        [int]$TimeoutSeconds = 60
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

if (-not (Test-Path $SchemaFile)) {
    throw "File schema tidak ditemukan: $SchemaFile"
}

$repoRoot = Split-Path -Parent $PSScriptRoot
$dbName = Get-EnvValue -Name 'CBTADMIN_DB_NAME' -DefaultValue 'cbtadmin'
$rootPassword = Get-EnvValue -Name 'CBTADMIN_ROOT_PASSWORD' -DefaultValue 'root_change_me'

Push-Location $repoRoot
try {
    docker compose up -d cbtadmin-db cbtadmin-web
    Wait-ForComposeService -ServiceName 'cbtadmin-db'
    Get-Content -Raw $SchemaFile | docker compose exec -T cbtadmin-db mariadb -uroot "-p$rootPassword" $dbName
}
finally {
    Pop-Location
}

Write-Host "Schema CBT Admin berhasil di-import ke database '$dbName'."
