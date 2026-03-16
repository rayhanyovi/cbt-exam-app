$serviceNames = @('Apache2.4', 'mysql')

foreach ($name in $serviceNames) {
    $service = Get-Service -Name $name -ErrorAction SilentlyContinue
    if (-not $service) {
        Write-Host "Service $name tidak ditemukan, dilewati."
        continue
    }

    if ($service.Status -eq 'Running') {
        Write-Host "Menghentikan service $name..."
        Stop-Service -Name $name -Force
    }

    Write-Host "Menonaktifkan startup otomatis untuk $name..."
    Set-Service -Name $name -StartupType Disabled
}

Write-Host 'Service host yang bentrok sudah diproses.'
