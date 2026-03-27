# Exam Workspace

Workspace ini adalah payung operasional untuk dua project utama:

- `cbt-exam`
  Moodle-based exam server, termasuk plugin bridge untuk operasi CBT.
- `cbt-admin-dashboard`
  Dashboard admin CBT baru yang menggantikan aplikasi legacy berbasis ionCube.

## Struktur

- `docker-compose.yml`
  Orkestrasi stack Docker untuk Moodle, admin dashboard, database, Redis, dan proxy.
- `docker/`
  Dockerfile dan konfigurasi image/container.
- `ops/`
  Script PowerShell untuk bootstrap, reset, seed demo, smoke test, dan helper deployment.
- `DOCKER-DEPLOY.md`
  Panduan deploy dan operasi stack Docker.

## Cara jalan cepat

```powershell
docker compose up -d --build
```

Atau lewat helper:

```powershell
powershell -ExecutionPolicy Bypass -File .\ops\start-docker-stack.ps1 -Port 8080
```

Kalau mau stack otomatis jalan saat Windows menyala dan tetap `git pull` dulu sebelum build:

```powershell
powershell -ExecutionPolicy Bypass -File .\ops\install-startup-task.ps1
```

## Catatan repo

- Root `C:\exam` dipakai sebagai repo payung untuk infra dan dokumentasi workspace.
- `cbt-exam` dan `cbt-admin-dashboard` tetap dikelola sebagai repo Git terpisah.
- File runtime lokal seperti `.env` dan file audit sementara tidak dimasukkan ke repo root.
