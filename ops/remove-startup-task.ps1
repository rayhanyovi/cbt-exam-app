param(
    [string]$TaskName = 'CBT Docker Auto Start'
)

Unregister-ScheduledTask -TaskName $TaskName -Confirm:$false -ErrorAction Stop
Write-Host "Scheduled Task '$TaskName' berhasil dihapus."
