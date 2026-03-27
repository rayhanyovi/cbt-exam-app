param(
    [string]$TaskName = 'CBT Docker Auto Start',
    [int]$DelaySeconds = 45,
    [int]$DockerReadyTimeoutSeconds = 300,
    [switch]$AtStartup
)

$repoRoot = Split-Path -Parent $PSScriptRoot
$runnerScript = Join-Path $PSScriptRoot 'start-docker-stack-on-boot.ps1'

if (-not (Test-Path $runnerScript)) {
    throw "Script runner startup tidak ditemukan: $runnerScript"
}

$escapedRunnerScript = $runnerScript.Replace("'", "''")
$taskCommand = "powershell.exe -ExecutionPolicy Bypass -File '$escapedRunnerScript' -DockerReadyTimeoutSeconds $DockerReadyTimeoutSeconds"

if ($AtStartup) {
    $trigger = New-ScheduledTaskTrigger -AtStartup
}
else {
    $trigger = New-ScheduledTaskTrigger -AtLogOn -User $env:USERNAME
}

if ($DelaySeconds -gt 0) {
    $trigger.Delay = "PT${DelaySeconds}S"
}

$action = New-ScheduledTaskAction -Execute 'powershell.exe' -Argument "-ExecutionPolicy Bypass -File `"$runnerScript`" -DockerReadyTimeoutSeconds $DockerReadyTimeoutSeconds"
$settings = New-ScheduledTaskSettingsSet `
    -AllowStartIfOnBatteries `
    -DontStopIfGoingOnBatteries `
    -MultipleInstances IgnoreNew `
    -StartWhenAvailable

if ($AtStartup) {
    $principal = New-ScheduledTaskPrincipal -UserId 'SYSTEM' -LogonType ServiceAccount -RunLevel Highest
}
else {
    $principal = New-ScheduledTaskPrincipal -UserId $env:USERNAME -LogonType Interactive -RunLevel Highest
}

Register-ScheduledTask `
    -TaskName $TaskName `
    -Action $action `
    -Trigger $trigger `
    -Settings $settings `
    -Principal $principal `
    -Force | Out-Null

Write-Host "Scheduled Task '$TaskName' berhasil dibuat."
Write-Host "Command  : $taskCommand"
Write-Host ('Trigger  : ' + ($(if ($AtStartup) { 'At startup' } else { "At logon untuk $env:USERNAME" })))
Write-Host "Delay    : $DelaySeconds detik"
Write-Host "Timeout  : tunggu Docker sampai $DockerReadyTimeoutSeconds detik"
