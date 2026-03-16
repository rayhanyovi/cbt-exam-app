# Overview `cbt-admin-dashboard`

## Ringkasan cepat

- Project ini sekarang diperlakukan sebagai aplikasi admin baru berbasis CodeIgniter 3 di `www/cbtadmin`.
- Fokus deploy saat ini bukan lagi mempertahankan logic legacy ionCube, tetapi membangun panel operasional yang sepenuhnya kita kontrol.
- Database target adalah MariaDB fresh yang dibootstrap otomatis saat container pertama kali mengakses instance kosong.
- Schema sekarang tidak berhenti di bootstrap awal saja. Sudah ada mekanisme migration bertahap untuk perubahan fase berikutnya.

## Kondisi terkini arsitektur

- Entry point web tetap: `/cbtadmin/`
- Framework dasar tetap: CodeIgniter 3
- Theme dasar yang dipakai ulang:
  - `theme/azzara/assets`
  - `theme/azzara/assets/css/bootstrap.min.css`
  - `theme/azzara/assets/css/fonts.css`
- UI baru ada di:
  - `application/views/layouts`
  - `application/views/partials`
  - `application/views/auth`
  - `application/views/activity_logs`
  - `application/views/activities`
  - `application/views/dashboard`
  - `application/views/documents`
  - `application/views/exam_control`
  - `application/views/participant_status`
  - `application/views/rooms`
  - `application/views/exam_sessions`
  - `application/views/participants`
  - `application/views/proctors`
  - `application/views/reset_login`
  - `application/views/results`
  - `application/views/settings`

## Modul yang sekarang jadi source of truth

- `Auth`
  Login/logout admin baru. Login sekarang bisa memakai email atau username.
- `Dashboard`
  Ringkasan operasional, runtime snapshot, dan status integrasi.
- `Activities`
  CRUD kegiatan ujian sebagai konteks operasional CBT.
- `Activity_logs`
  Audit trail dasar untuk aksi sensitif admin baru, termasuk filter operator/tanggal dan export CSV.
- `Exam_control`
  Token manual, kegiatan aktif, sesi aktif, dan runtime flags dasar.
- `Rooms`
  CRUD ruang ujian, termasuk kode login proktor dan passcode ruang.
- `Exam_sessions`
  CRUD sesi ujian.
- `Participants`
  CRUD peserta plus field operasional untuk kelas, kelompok sesi, nomor duduk, username Moodle, password awal, dan import template CSV/XLS/XLSX.
- `Participant_status_runtime`
  Monitoring status runtime peserta, block/unblock, dan riwayat event.
- `Proctors`
  CRUD admin ruang/proktor dengan login terpisah.
- `Reset_login_runtime`
  Reset login peserta aktif atau peserta yang perlu dipaksa masuk ulang.
- `Moodle_integration`
  Read-only bridge ke PostgreSQL Moodle untuk status koneksi, install state, user, course, quiz, ringkasan attempt, plus maintenance cache Moodle dan snapshot server ringan.
- `Results`
  Snapshot hasil ujian internal, edit nilai manual, dan export CSV/Excel-compatible.
- `Documents`
  Generator dokumen operasional HTML print untuk kode proktor, kartu peserta, daftar hadir, dan berita acara.
- `Settings`
  Konfigurasi nama aplikasi, instansi, URL Moodle, timezone, dan catatan.

## File backend paling penting

- `www/cbtadmin/application/config/config.php`
  Base URL env-aware dan session/cookie setup.
- `www/cbtadmin/application/config/database.php`
  Koneksi MariaDB admin + koneksi PostgreSQL Moodle berbasis environment variables Docker.
- `www/cbtadmin/application/config/routes.php`
  Routing utama admin baru.
- `www/cbtadmin/application/hooks/BootstrapSchema.php`
  Bootstrap schema + migration + seed default admin/settings.
- `www/cbtadmin/application/schema/base.sql`
  Skema dasar admin baru.
- `www/cbtadmin/application/schema/migrations`
  Upgrade schema bertahap setelah bootstrap awal.
- `www/cbtadmin/application/core/MY_Controller.php`
  Base controller untuk public/authenticated area + guard role dasar + print layout.
- `www/cbtadmin/application/models/*`
  Source of truth model baru.
- `www/cbtadmin/application/models/Moodle_integration_model.php`
  Pembacaan read-only ke PostgreSQL Moodle.
- `www/cbtadmin/application/libraries/Moodle_maintenance_service.php`
  Snapshot server ringan + purge/delete target cache Moodledata yang aman.
- `www/cbtadmin/application/views/layouts/print.php`
  Layout khusus untuk dokumen print-ready.

## Data model awal

- `admin_users`
- `exam_activities`
- `settings`
- `rooms`
- `exam_sessions`
- `participants`
- `participant_runtime_statuses`
- `participant_runtime_events`
- `participant_result_snapshots`
- `activity_logs`
- `schema_version`

Ini schema minimal untuk membuktikan alur write data baru sudah berfungsi tanpa relasi ke sistem lama.

Catatan:

- `admin_users` sekarang memuat:
  - `username`
  - `role` (`superadmin`, `admin`, `proctor`)
  - `room_id` untuk membatasi akun admin ruang
- runtime flags awal masih disimpan di `settings`, belum dipisah ke tabel khusus
- threshold kelulusan hasil internal sekarang memakai `settings.passing_score`
- monitoring peserta sekarang memakai tabel runtime terpisah:
  - `participant_runtime_statuses`
  - `participant_runtime_events`
- hasil ujian internal sekarang memakai tabel:
  - `participant_result_snapshots`
- field operasional peserta sekarang juga mencakup:
  - `class_group`
  - `session_group`
  - `seat_number`
  - `moodle_username`
  - `initial_password`
- field operasional ruang sekarang juga mencakup:
  - `proctor_login_code`
  - `proctor_passcode`

## Integrasi Moodle yang tetap dipertahankan

- Container admin tetap melihat Moodle di:
  - `/home/ujian/www/moodle`
  - `/home/ujian/www/moodledata`
- Container admin sekarang juga siap membaca PostgreSQL Moodle lewat env:
  - `MOODLE_DBHOST`
  - `MOODLE_DBPORT`
  - `MOODLE_DBNAME`
  - `MOODLE_DBUSER`
  - `MOODLE_DBPASS`
  - `MOODLE_DBPREFIX`
- URL Moodle diperlakukan sebagai config operasional melalui `settings.moodle_base_url` dan env `CBTADMIN_MOODLE_URL`.
- Artinya:
  - admin baru bisa berjalan sendiri
  - punya read-only bridge awal ke DB Moodle
  - dan tetap siap diberi integrasi filesystem atau deep-link yang lebih dalam nanti

## Status legacy

- Folder lama masih mengandung banyak file terenkripsi ionCube:
  - controller lama
  - model lama
  - helper lama
  - config tertentu dari aplikasi lama
- Mulai titik ini, file-file itu dianggap:
  - referensi historis
  - sumber inspirasi nama domain/fitur
  - bukan dependency aktif untuk deploy baru

Kalau nanti perlu bersih-bersih repo, kandidat utama untuk dipisah adalah artefak legacy yang tidak lagi dipakai runtime.

## Workflow kerja yang aman ke depan

- Untuk perubahan fitur baru, sentuh area source of truth baru saja.
- Jangan membangun feature baru di atas controller/model ionCube lama.
- Anggap schema `base.sql` + folder migration sebagai kontrak awal data admin.
- Jika butuh reset state admin, cukup reset volume MariaDB CBT Admin; hook bootstrap akan menyiapkan ulang akun default dan setting dasar.

## Titik masuk paling berguna nanti

- Login flow:
  - `application/controllers/Auth.php`
- Dashboard:
  - `application/controllers/Dashboard.php`
  - `application/views/dashboard/index.php`
- Kegiatan ujian:
  - `application/controllers/Activities.php`
  - `application/models/Exam_activity_model.php`
- Kontrol ujian:
  - `application/controllers/Exam_control.php`
  - `application/views/exam_control/index.php`
- CRUD data:
  - `application/controllers/Rooms.php`
  - `application/controllers/Exam_sessions.php`
  - `application/controllers/Participants.php`
  - `application/controllers/Proctors.php`
- Monitoring peserta:
  - `application/controllers/Participant_status_runtime.php`
  - `application/controllers/Reset_login_runtime.php`
  - `application/models/Participant_runtime_model.php`
- Integrasi Moodle:
  - `application/controllers/Moodle_integration.php`
  - `application/models/Moodle_integration_model.php`
  - `application/views/moodle_integration/index.php`
- Hasil ujian:
  - `application/controllers/Results.php`
  - `application/models/Participant_result_model.php`
  - `application/views/results/index.php`
  - `application/views/results/form.php`
- Dokumen ujian:
  - `application/controllers/Documents.php`
  - `application/views/documents/index.php`
  - `application/views/documents/print_*.php`
- Audit log:
  - `application/controllers/Activity_logs.php`
  - `application/views/activity_logs/index.php`
- Bootstrap DB:
  - `application/hooks/BootstrapSchema.php`
  - `application/schema/base.sql`
  - `application/schema/migrations/002_phase1_foundation.sql`
  - `application/schema/migrations/003_participant_runtime.sql`
  - `application/schema/migrations/004_documents_and_exports.sql`
  - `application/schema/migrations/005_results_export.sql`
- Styling:
  - `theme/azzara/assets/css/cbt-fresh.css`
- Ops:
  - `ops/smoke-test.ps1`
  - `ops/seed-cbtadmin-demo.ps1`
  - `ops/cbtadmin-demo-seed.sql`

## Catatan penting untuk saya ke depan

- Jangan lagi berasumsi auth dan business logic tersembunyi di ionCube.
- Context kerja utama sekarang adalah fresh admin yang kita tulis sendiri.
- Jika ada bug runtime, prioritaskan file baru yang plain-text.
- Legacy hanya disentuh kalau memang ada kebutuhan migrasi atau referensi domain.
- Untuk demo atau smoke test yang lebih hidup, seed representatif sekarang bisa dimasukkan lewat `ops/seed-cbtadmin-demo.ps1`.
- Export Excel saat ini memakai format `.xls` yang ramah dibuka Excel, bukan writer `native .xlsx`.
- Route `Moodle Integration` akan tetap berguna walau Moodle belum selesai di-install; di kondisi itu dia akan menampilkan status PostgreSQL connected tetapi install masih pending.
- Route `Moodle Integration` sekarang juga memuat action operasional `Purge Caches` dan `Delete Caches` yang bekerja langsung pada target direktori cache Moodledata yang di-whitelist.
