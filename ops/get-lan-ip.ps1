$candidates = Get-NetIPAddress -AddressFamily IPv4 |
    Where-Object {
        $_.IPAddress -notlike '127.*' -and
        $_.IPAddress -notlike '169.254.*' -and
        $_.IPAddress -notlike '172.25.*'
    } |
    Sort-Object InterfaceMetric, SkipAsSource

if (-not $candidates) {
    throw 'Tidak menemukan IPv4 LAN yang layak dipakai.'
}

$candidates | Select-Object -First 1 -ExpandProperty IPAddress
