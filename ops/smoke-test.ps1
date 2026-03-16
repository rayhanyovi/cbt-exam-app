param(
    [int]$Port,
    [switch]$RequireMoodleInstalled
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
$effectivePort = if ($PSBoundParameters.ContainsKey('Port')) {
    $Port
}
else {
    [int](Get-EnvValue -Name 'PROXY_PORT' -DefaultValue '80')
}
$portSuffix = if ($effectivePort -eq 80) { '' } else { ":$effectivePort" }

$checks = @(
    "http://$lanIp$portSuffix/",
    "http://$lanIp$portSuffix/cbtadmin/"
)

foreach ($url in $checks) {
    try {
        $response = Invoke-WebRequest -Uri $url -UseBasicParsing -TimeoutSec 30
        if ($url -like '*cbtadmin/*' -and $response.Content -notmatch 'Masuk ke dashboard|Fresh Admin Console|CBT Admin') {
            throw "Response dari $url tidak terlihat seperti halaman admin baru."
        }

        Write-Host "[OK] $url -> HTTP $($response.StatusCode)"
    }
    catch {
        Write-Host "[FAIL] $url -> $($_.Exception.Message)"
        exit 1
    }
}

try {
    $adminIdentity = Get-EnvValue -Name 'CBTADMIN_DEFAULT_ADMIN_USERNAME' -DefaultValue ''
    if (-not $adminIdentity) {
        $adminIdentity = Get-EnvValue -Name 'CBTADMIN_DEFAULT_ADMIN_EMAIL' -DefaultValue 'admin@cbt.local'
    }
    $adminPassword = Get-EnvValue -Name 'CBTADMIN_DEFAULT_ADMIN_PASSWORD' -DefaultValue 'Admin123!Change'
    $adminBase = "http://$lanIp$portSuffix/cbtadmin"
    $session = New-Object Microsoft.PowerShell.Commands.WebRequestSession

    $null = Invoke-WebRequest -Uri "$adminBase/login" -WebSession $session -UseBasicParsing -TimeoutSec 30
    try {
        Invoke-WebRequest `
            -Uri "$adminBase/login" `
            -Method Post `
            -Body @{ identity = $adminIdentity; password = $adminPassword } `
            -WebSession $session `
            -MaximumRedirection 0 `
            -UseBasicParsing `
            -TimeoutSec 30 | Out-Null
    }
    catch {
        if (-not $_.Exception.Response) {
            throw
        }
    }

    $authenticatedChecks = @(
        "$adminBase/dashboard",
        "$adminBase/exam-sessions",
        "$adminBase/exam-control",
        "$adminBase/participants/import",
        "$adminBase/participant-status",
        "$adminBase/reset-login",
        "$adminBase/documents",
        "$adminBase/documents/proctor-codes",
        "$adminBase/documents/participant-cards",
        "$adminBase/documents/attendance-sheet",
        "$adminBase/documents/minutes-report",
        "$adminBase/moodle-integration",
        "$adminBase/results",
        "$adminBase/activity-logs"
    )

    foreach ($url in $authenticatedChecks) {
        $response = Invoke-WebRequest -Uri $url -WebSession $session -UseBasicParsing -TimeoutSec 30
        if ($response.StatusCode -ne 200) {
            throw "Route $url tidak mengembalikan HTTP 200."
        }

        Write-Host "[OK] $url -> HTTP $($response.StatusCode)"
    }

    if ($RequireMoodleInstalled) {
        $moodleIntegration = Invoke-WebRequest -Uri "$adminBase/moodle-integration" -WebSession $session -UseBasicParsing -TimeoutSec 30
        $looksInstalled = $moodleIntegration.Content -match 'Detected' -or $moodleIntegration.Content -match 'Terdeteksi'
        $hasQuizCatalog = $moodleIntegration.Content -match 'Quiz Moodle' -or $moodleIntegration.Content -match 'course quiz'
        if (-not $looksInstalled) {
            throw 'Moodle Integration belum menunjukkan status installed/detected.'
        }

        if (-not $hasQuizCatalog) {
            throw 'Moodle Integration belum menampilkan catalog quiz yang bisa dipetakan.'
        }

        Write-Host "[OK] $adminBase/moodle-integration -> installed + quiz catalog detected"
    }

    $exportResponse = Invoke-WebRequest -Uri "$adminBase/participants/export-moodle" -WebSession $session -UseBasicParsing -TimeoutSec 30
    if ($exportResponse.StatusCode -ne 200) {
        throw 'Route export Moodle tidak mengembalikan HTTP 200.'
    }

    $contentType = [string] $exportResponse.Headers.'Content-Type'
    $looksLikeCsv = $contentType -match 'text/csv' -or $exportResponse.Content -match '^username,password,'
    $looksLikeParticipantsPage = $exportResponse.Content -match '<h3>Peserta</h3>'

    if (-not $looksLikeCsv -and -not $looksLikeParticipantsPage) {
        throw 'Route export Moodle merespons, tetapi outputnya tidak terlihat seperti CSV atau halaman peserta.'
    }

    Write-Host "[OK] $adminBase/participants/export-moodle -> HTTP $($exportResponse.StatusCode)"

    $templateCsv = Invoke-WebRequest -Uri "$adminBase/participants/template-csv" -WebSession $session -UseBasicParsing -TimeoutSec 30
    $templateCsvType = [string] $templateCsv.Headers.'Content-Type'
    $templateCsvLooksValid = $templateCsvType -match 'text/csv' -or $templateCsv.Content -match '^registration_number,full_name,'
    if (-not $templateCsvLooksValid) {
        throw 'Route template peserta CSV merespons, tetapi outputnya tidak terlihat seperti CSV.'
    }

    Write-Host "[OK] $adminBase/participants/template-csv -> HTTP $($templateCsv.StatusCode)"

    $templateExcel = Invoke-WebRequest -Uri "$adminBase/participants/template-excel" -WebSession $session -UseBasicParsing -TimeoutSec 30
    $templateExcelType = [string] $templateExcel.Headers.'Content-Type'
    $templateExcelLooksValid = $templateExcelType -match 'application/vnd.ms-excel' -or $templateExcel.Content -match '<table border=\"1\">'
    if (-not $templateExcelLooksValid) {
        throw 'Route template peserta Excel merespons, tetapi outputnya tidak terlihat seperti file Excel-compatible.'
    }

    Write-Host "[OK] $adminBase/participants/template-excel -> HTTP $($templateExcel.StatusCode)"

    $resultsCsv = Invoke-WebRequest -Uri "$adminBase/results/export-csv" -WebSession $session -UseBasicParsing -TimeoutSec 30
    $resultsCsvType = [string] $resultsCsv.Headers.'Content-Type'
    $resultsCsvLooksValid = $resultsCsvType -match 'text/csv' -or $resultsCsv.Content -match '^session_code,session_title,subject_label,'
    $resultsPageFallback = $resultsCsv.Content -match '<h3>Hasil Ujian</h3>'
    if (-not $resultsCsvLooksValid -and -not $resultsPageFallback) {
        throw 'Route export hasil CSV merespons, tetapi outputnya tidak terlihat seperti CSV atau halaman hasil ujian.'
    }

    Write-Host "[OK] $adminBase/results/export-csv -> HTTP $($resultsCsv.StatusCode)"

    $resultsExcel = Invoke-WebRequest -Uri "$adminBase/results/export-xlsx" -WebSession $session -UseBasicParsing -TimeoutSec 30
    $resultsExcelType = [string] $resultsExcel.Headers.'Content-Type'
    $resultsExcelLooksValid = $resultsExcelType -match 'application/vnd.ms-excel' -or $resultsExcel.Content -match '<table border=\"1\">'
    $resultsExcelFallback = $resultsExcel.Content -match '<h3>Hasil Ujian</h3>'
    if (-not $resultsExcelLooksValid -and -not $resultsExcelFallback) {
        throw 'Route export hasil Excel merespons, tetapi outputnya tidak terlihat seperti file Excel-compatible atau halaman hasil ujian.'
    }

    Write-Host "[OK] $adminBase/results/export-xlsx -> HTTP $($resultsExcel.StatusCode)"

    $activityLogsExport = Invoke-WebRequest -Uri "$adminBase/activity-logs/export-csv" -WebSession $session -UseBasicParsing -TimeoutSec 30
    $activityLogsExportType = [string] $activityLogsExport.Headers.'Content-Type'
    $activityLogsExportLooksValid = $activityLogsExportType -match 'text/csv' -or $activityLogsExport.Content -match '^created_at,action,description,'
    $activityLogsFallback = $activityLogsExport.Content -match '<h3>Audit Log</h3>'
    if (-not $activityLogsExportLooksValid -and -not $activityLogsFallback) {
        throw 'Route export audit log merespons, tetapi outputnya tidak terlihat seperti CSV atau halaman audit log.'
    }

    Write-Host "[OK] $adminBase/activity-logs/export-csv -> HTTP $($activityLogsExport.StatusCode)"
}
catch {
    Write-Host "[FAIL] Authenticated admin checks -> $($_.Exception.Message)"
    exit 1
}

Write-Host 'Smoke test selesai.'
