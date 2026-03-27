param(
    [int]$Port,
    [int]$DockerReadyTimeoutSeconds = 300,
    [int]$PollIntervalSeconds = 5
)

$repoRoot = Split-Path -Parent $PSScriptRoot
$startScript = Join-Path $PSScriptRoot 'start-docker-stack.ps1'

if (-not (Test-Path $startScript)) {
    throw "Script start stack tidak ditemukan: $startScript"
}

$deadline = (Get-Date).AddSeconds($DockerReadyTimeoutSeconds)
$dockerReady = $false

Write-Host 'Menunggu Docker siap sebelum menjalankan auto update dan build...'

while ((Get-Date) -lt $deadline) {
    try {
        docker info | Out-Null
        $dockerReady = $true
        break
    }
    catch {
        Start-Sleep -Seconds $PollIntervalSeconds
    }
}

if (-not $dockerReady) {
    throw "Docker belum siap dalam $DockerReadyTimeoutSeconds detik."
}

Push-Location $repoRoot
try {
    if ($PSBoundParameters.ContainsKey('Port')) {
        & $startScript -Port $Port
    }
    else {
        & $startScript
    }
}
finally {
    Pop-Location
}
