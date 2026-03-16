param(
    [int]$Port
)

$repoRoot = Split-Path -Parent $PSScriptRoot

Push-Location $repoRoot
try {
    if ($PSBoundParameters.ContainsKey('Port')) {
        $env:PROXY_PORT = [string] $Port
    }

    & "$PSScriptRoot\reset-cbtadmin-db.ps1"
    & "$PSScriptRoot\seed-cbtadmin-demo.ps1"
    & "$PSScriptRoot\reset-moodle-db.ps1"
    & "$PSScriptRoot\install-moodle.ps1"
    & "$PSScriptRoot\bootstrap-moodle-demo.ps1"
    & "$PSScriptRoot\smoke-test.ps1" -RequireMoodleInstalled
}
finally {
    Pop-Location
}

Write-Host 'Bootstrap live exam demo selesai. Kamu bisa langsung coba login admin dan proktor, lalu cek session demo yang sudah terhubung ke Moodle.'
