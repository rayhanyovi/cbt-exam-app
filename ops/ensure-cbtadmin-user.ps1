Write-Host 'Script ini sudah deprecated.'
Write-Host 'CBT Admin baru tidak lagi memakai flow kredensial legacy ionCube.'
Write-Host 'Gunakan .env untuk menentukan user/password MariaDB baru, lalu reset volume admin bila perlu:'
Write-Host '  powershell -ExecutionPolicy Bypass -File .\ops\reset-cbtadmin-db.ps1'
