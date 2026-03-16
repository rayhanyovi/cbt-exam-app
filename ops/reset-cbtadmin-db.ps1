param()

$repoRoot = Split-Path -Parent $PSScriptRoot
$volumes = @(
    'cbt-server_cbtadmin-mariadb-data',
    'cbt-server_cbtadmin-mysql-socket'
)

Push-Location $repoRoot
try {
    docker compose stop cbtadmin-web cbtadmin-db | Out-Null
    docker compose rm -f cbtadmin-web cbtadmin-db | Out-Null

    foreach ($volume in $volumes) {
        $existing = docker volume ls --format '{{.Name}}' | Where-Object { $_ -eq $volume }
        if ($existing) {
            docker volume rm $volume | Out-Null
            Write-Host "Removed volume: $volume"
        }
    }

    docker compose up -d cbtadmin-db cbtadmin-web | Out-Null
}
finally {
    Pop-Location
}

Write-Host 'CBT Admin database volume sudah direset. Schema fresh akan dibootstrap otomatis saat aplikasi diakses.'
