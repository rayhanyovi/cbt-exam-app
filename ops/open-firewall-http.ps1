param(
    [int]$Port = 80
)

$ruleName = "CBT Docker HTTP $Port"

$rule = Get-NetFirewallRule -DisplayName $ruleName -ErrorAction SilentlyContinue
if (-not $rule) {
    New-NetFirewallRule `
        -DisplayName $ruleName `
        -Direction Inbound `
        -Action Allow `
        -Protocol TCP `
        -LocalPort $Port

    Write-Host "Firewall rule '$ruleName' berhasil dibuat."
}
else {
    Write-Host "Firewall rule '$ruleName' sudah ada."
}
