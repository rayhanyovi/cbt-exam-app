param(
    [switch]$SkipIfDisabled
)

function Get-EnvValue {
    param(
        [string]$Name,
        [string]$DefaultValue = ''
    )

    $fromProcess = [Environment]::GetEnvironmentVariable($Name)
    if ($null -ne $fromProcess -and $fromProcess -ne '') {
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

function Get-BooleanEnvValue {
    param(
        [string]$Name,
        [bool]$DefaultValue
    )

    $rawValue = Get-EnvValue -Name $Name -DefaultValue ''
    if ([string]::IsNullOrWhiteSpace($rawValue)) {
        return $DefaultValue
    }

    switch ($rawValue.Trim().ToLowerInvariant()) {
        '1' { return $true }
        'true' { return $true }
        'yes' { return $true }
        'on' { return $true }
        '0' { return $false }
        'false' { return $false }
        'no' { return $false }
        'off' { return $false }
        default {
            throw "Nilai boolean untuk $Name tidak valid: '$rawValue'. Gunakan true/false."
        }
    }
}

$repoRoot = Split-Path -Parent $PSScriptRoot
$isEnabled = Get-BooleanEnvValue -Name 'GIT_AUTO_PULL_ENABLED' -DefaultValue $false

if (-not $isEnabled) {
    if (-not $SkipIfDisabled) {
        Write-Host 'Auto git pull nonaktif. Lewati sinkronisasi repo.'
    }
    return
}

Push-Location $repoRoot
try {
    $gitDir = Join-Path $repoRoot '.git'
    if (-not (Test-Path $gitDir)) {
        throw "Folder ini bukan working tree git: $repoRoot"
    }

    $allowDirty = Get-BooleanEnvValue -Name 'GIT_PULL_ALLOW_DIRTY' -DefaultValue $false
    $statusLines = @(git status --porcelain)
    if (-not $allowDirty -and $statusLines.Count -gt 0) {
        throw 'Working tree punya perubahan lokal. Commit/stash dulu atau set GIT_PULL_ALLOW_DIRTY=true kalau memang mau tetap pull.'
    }

    $remote = Get-EnvValue -Name 'GIT_PULL_REMOTE' -DefaultValue 'origin'
    $branch = Get-EnvValue -Name 'GIT_PULL_BRANCH' -DefaultValue ''
    if ([string]::IsNullOrWhiteSpace($branch)) {
        $branch = (git rev-parse --abbrev-ref HEAD).Trim()
    }

    if ([string]::IsNullOrWhiteSpace($branch) -or $branch -eq 'HEAD') {
        throw 'Branch aktif tidak bisa dideteksi. Isi GIT_PULL_BRANCH di .env.'
    }

    $strategy = Get-EnvValue -Name 'GIT_PULL_STRATEGY' -DefaultValue '--ff-only'

    Write-Host "Sinkronisasi repo dari $remote/$branch ..."
    Write-Host 'Autentikasi mengikuti credential Git yang sudah tersedia di PC ini.'
    git fetch $remote $branch
    git pull $strategy $remote $branch
}
finally {
    Pop-Location
}
