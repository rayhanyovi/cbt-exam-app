# Docker Deployment for CBT Server

## Target topology

- Moodle: `http://<LAN-IP>/`
- CBT Admin: `http://<LAN-IP>/cbtadmin/`
- Reverse proxy: Nginx
- Moodle runtime:
  - PHP 7.4 + Apache
  - PostgreSQL 13
  - Redis 7
- CBT Admin runtime:
  - PHP 7.4 + Apache
  - MariaDB 10.6

## What changed

- `cbt-admin-dashboard` sekarang dianggap project baru sepenuhnya.
- Aplikasi admin lama yang bergantung pada ionCube tidak lagi jadi dependency runtime.
- Admin baru dibangun di atas skeleton CodeIgniter 3 yang sudah ada dan memakai:
  - login admin lokal
  - dashboard operasional
  - CRUD `rooms`
  - CRUD `exam_sessions`
  - CRUD `participants`
  - import peserta CSV/XLS/XLSX
  - Moodle integration read-only
  - purge/delete cache Moodledata dari UI admin
  - dokumen operasional ujian
  - export peserta Moodle CSV
  - hasil ujian internal + export CSV/Excel-compatible
  - audit log operasional dasar + export CSV
  - pengaturan dasar server
- Schema database CBT Admin dibootstrap otomatis saat container web pertama kali mengakses MariaDB kosong.

## Environment variables

Minimal block yang perlu diisi di `.env`:

```env
PROXY_PORT=80
GIT_AUTO_PULL_ENABLED=false
GIT_PULL_REMOTE=origin
GIT_PULL_BRANCH=main
GIT_PULL_STRATEGY=--ff-only
GIT_PULL_ALLOW_DIRTY=false

MOODLE_DBHOST=moodle-db
MOODLE_DBPORT=5432
MOODLE_DBNAME=dbformoodle
MOODLE_DBUSER=moodledbuser
MOODLE_DBPASS=moodledbpasswrd
MOODLE_DBPREFIX=mdl_

CBTADMIN_CI_ENV=production
CBTADMIN_DB_HOST=cbtadmin-db
CBTADMIN_DB_PORT=3306
CBTADMIN_DB_NAME=cbtadmin
CBTADMIN_DB_USER=cbtadmin
CBTADMIN_DB_PASSWORD=cbtadmin_pass
CBTADMIN_ROOT_PASSWORD=root_change_me

CBTADMIN_APP_NAME=CBT Admin
CBTADMIN_SCHOOL_NAME=Server CBT
CBTADMIN_MOODLE_URL=http://localhost/
CBTADMIN_DEFAULT_ADMIN_NAME=Administrator CBT
CBTADMIN_DEFAULT_ADMIN_EMAIL=admin@cbt.local
CBTADMIN_DEFAULT_ADMIN_PASSWORD=Admin123!Change
CBTADMIN_ENCRYPTION_KEY=change-this-cbt-admin-encryption-key
CBTADMIN_TIMEZONE=Asia/Jakarta
```

Catatan:

- Jika `GIT_AUTO_PULL_ENABLED=true`, helper `ops/start-docker-stack.ps1` akan menjalankan `git fetch` + `git pull` dulu sebelum `docker compose up -d --build`.
- Default strategy `--ff-only` dipilih supaya update gagal kalau history divergen, jadi lebih aman untuk server lokal.
- Script mengikuti credential Git yang sudah login di PC ini. Karena remote repo memakai HTTPS, paling praktis pakai Git Credential Manager / kredensial akun GitHub yang sudah tersimpan di host.
- `MOODLE_DB*` sekarang dipakai juga oleh container admin untuk read-only bridge ke PostgreSQL Moodle.
- `CBTADMIN_DEFAULT_ADMIN_*` dipakai untuk bootstrap akun pertama.
- Jika database admin direset kosong, akun ini akan dibuat lagi otomatis.
- Setelah login pertama, ganti password default lewat workflow yang nanti kita tambah atau langsung ganti env lalu reset DB admin.

## First-time setup

1. Copy `.env.example` ke `.env` jika belum ada.
2. Sesuaikan `PROXY_PORT`, password database, dan metadata admin awal.
3. Jalankan stack:

```powershell
docker compose up -d --build
```

Atau lewat helper:

```powershell
powershell -ExecutionPolicy Bypass -File .\ops\start-docker-stack.ps1
```

Catatan penting:

- Auto `git pull` hanya terjadi lewat helper `ops/start-docker-stack.ps1`.
- Kalau tetap menjalankan `docker compose up -d --build` langsung, Docker tidak akan otomatis menarik update source code dari GitHub.

Kalau masih bentrok dengan Apache host, pakai port alternatif:

```powershell
powershell -ExecutionPolicy Bypass -File .\ops\start-docker-stack.ps1 -Port 8080
```

## Auto start saat PC menyala

Kalau ingin flow ini jalan otomatis saat Windows menyala:

- tunggu Docker siap
- `git pull` dari GitHub
- `docker compose up -d --build`

pakai helper berikut:

```powershell
powershell -ExecutionPolicy Bypass -File .\ops\install-startup-task.ps1
```

Default-nya task dibuat `AtLogOn` untuk user Windows yang sedang aktif, dengan delay `45` detik lalu menunggu Docker siap sampai `300` detik.

Kalau mau task dijalankan saat boot Windows, bukan saat user login:

```powershell
powershell -ExecutionPolicy Bypass -File .\ops\install-startup-task.ps1 -AtStartup
```

Catatan:

- Mode default `AtLogOn` biasanya paling cocok kalau Docker Desktop berjalan di session user.
- Mode `-AtStartup` lebih cocok kalau Docker engine memang sudah siap dari service host, tetapi pendaftaran task ini biasanya perlu PowerShell `Run as Administrator`.
- Script yang dipanggil task adalah `ops/start-docker-stack-on-boot.ps1`, yang akan polling Docker dulu sebelum menjalankan `ops/start-docker-stack.ps1`.

Untuk menghapus task:

```powershell
powershell -ExecutionPolicy Bypass -File .\ops\remove-startup-task.ps1
```

## Permission yang dibutuhkan untuk auto update

Kalau ingin mode auto update aktif, host lokal ini butuh:

- Read access ke folder repo lokal ini supaya bisa menjalankan `git status`, `git fetch`, dan `git pull`.
- Write access ke working tree repo karena `git pull` akan memperbarui file source sebelum build Docker.
- Credential GitHub yang valid di host Windows ini. Bisa lewat login Git Credential Manager, GitHub Desktop, atau helper credential Git lain yang sudah tersimpan.
- Network outbound ke GitHub port `443`, karena remote repo memakai HTTPS.
- Permission menjalankan Docker daemon lokal untuk `docker compose up -d --build`.
- Permission membuat Windows Scheduled Task kalau ingin auto start saat boot/login.
- Untuk mode `-AtStartup`, biasanya perlu hak Administrator karena task dijalankan sebagai `SYSTEM`.

Praktik yang disarankan:

- Pastikan `git pull` dari terminal biasa sudah berhasil tanpa prompt login yang mengganggu sebelum dijadikan flow auto update.
- Biarkan `GIT_PULL_ALLOW_DIRTY=false` supaya update gagal kalau ada perubahan lokal yang belum diamankan.

## Reset CBT Admin DB only

Kalau ingin mengulang admin dari nol tanpa menyentuh Moodle:

```powershell
powershell -ExecutionPolicy Bypass -File .\ops\reset-cbtadmin-db.ps1
```

Script ini hanya menghapus volume MariaDB milik CBT Admin, lalu menyalakan lagi `cbtadmin-db` dan `cbtadmin-web`.

## Seed demo opsional

Kalau ingin mengisi data simulasi representatif untuk ngetes dokumen, export, dan role proktor:

```powershell
powershell -ExecutionPolicy Bypass -File .\ops\seed-cbtadmin-demo.ps1
```

Seed ini akan membuat:

- 1 kegiatan ujian demo
- 2 ruang ujian demo
- 2 akun proktor demo
- 2 sesi demo
- 6 peserta demo
- runtime status dan event demo
 - snapshot hasil ujian demo

Akun proktor demo:

- `proktor.lab1` / `Proctor123!`
- `proktor.lab2` / `Proctor123!`

## Host preparation

Sebelum go-live di port `80`:

1. Jalankan `ops/stop-host-services.ps1` agar port `80/443/3306` tidak bentrok dengan service Windows native.
2. Jalankan `ops/open-firewall-http.ps1` agar port HTTP terbuka di LAN.

## Smoke tests

```powershell
powershell -ExecutionPolicy Bypass -File .\ops\smoke-test.ps1
```

Untuk stack di port non-80:

```powershell
powershell -ExecutionPolicy Bypass -File .\ops\smoke-test.ps1 -Port 8080
```

Script akan mengecek:

- root Moodle merespons
- `/cbtadmin/` merespons dan terlihat sebagai halaman admin baru
- route admin penting bisa dibuka setelah login
- route import peserta dan template download merespons normal
- route Moodle integration merespons normal
- action purge/delete cache tersedia dari halaman Moodle integration
- route dokumen ujian bisa dibuka
- route hasil ujian dan audit log bisa dibuka
- export audit log merespons normal
- export Moodle merespons normal
- export hasil ujian merespons normal

## Operational notes

- Path Linux untuk Moodle tetap dipertahankan di container CBT Admin:
  - `/home/ujian/www/moodle`
  - `/home/ujian/www/moodledata`
- Image `cbtadmin-web` sekarang juga membawa extension `pgsql` dan `pdo_pgsql` supaya admin baru bisa membaca PostgreSQL Moodle secara read-only.
- `cbt-exam/www/moodledata` tetap bind mount dari repo lokal agar state file Moodle tidak hilang.
- `cbt-exam/www/moodle/config.php` sudah env-aware untuk PostgreSQL dan Redis Docker.
- File legacy ionCube masih ada di repo sebagai referensi historis, tetapi tidak lagi jadi basis deploy baru.

## Current validation target

Setelah stack sehat, hasil yang diharapkan:

- `http://<ip>:<port>/` membuka Moodle
- `http://<ip>:<port>/cbtadmin/` membuka login admin baru
- login berhasil dengan akun default dari `.env`
- penambahan ruang, sesi, dan peserta benar-benar tersimpan di MariaDB Docker
