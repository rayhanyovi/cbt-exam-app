param(
    [int]$Port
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

$repoRoot = Split-Path -Parent $PSScriptRoot
$lanIp = & "$PSScriptRoot\get-lan-ip.ps1"
$envFile = Join-Path $repoRoot '.env'
$envExample = Join-Path $repoRoot '.env.example'

if (-not (Test-Path $envFile) -and (Test-Path $envExample)) {
    Copy-Item $envExample $envFile
    Write-Host "File .env belum ada, jadi saya salin dari .env.example. Silakan cek kredensial sebelum go-live."
}

$effectivePort = if ($PSBoundParameters.ContainsKey('Port')) {
    $Port
}
else {
    [int](Get-EnvValue -Name 'PROXY_PORT' -DefaultValue '80')
}

Push-Location $repoRoot
try {
    if ($PSBoundParameters.ContainsKey('Port')) {
        $env:PROXY_PORT = "$Port"
    }

    & "$PSScriptRoot\git-pull-before-build.ps1" -SkipIfDisabled
    docker compose up -d --build
}
finally {
    if ($PSBoundParameters.ContainsKey('Port')) {
        Remove-Item Env:PROXY_PORT -ErrorAction SilentlyContinue
    }

    Pop-Location
}

$portSuffix = if ($effectivePort -eq 80) { '' } else { ":$effectivePort" }

Write-Host ''
Write-Host "Stack aktif. Coba akses:"
Write-Host "  Moodle   : http://$lanIp$portSuffix/"
Write-Host "  CBTAdmin : http://$lanIp$portSuffix/cbtadmin/"
