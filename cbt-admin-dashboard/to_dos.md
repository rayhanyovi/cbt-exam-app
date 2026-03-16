# TODO Rekonstruksi `cbt-admin-dashboard`

## Status sekarang

- Runtime aktif saat ini adalah admin baru berbasis CodeIgniter 3 dengan DB fresh.
- Modul yang sudah ada baru mencakup:
  - login admin lokal
  - dashboard ringkas
  - CRUD ruang
  - CRUD sesi ujian
  - CRUD peserta
  - CRUD kegiatan ujian
  - CRUD admin ruang/proktor
  - kontrol ujian dasar untuk token dan runtime flags
  - dokumen operasional ujian
  - import peserta via template CSV/XLS/XLSX
  - export peserta Moodle CSV
  - Moodle integration read-only awal
  - hasil ujian internal + export CSV/Excel-compatible
  - audit log operasional dasar
  - pengaturan dasar
- Rekonstruksi belum selesai. Masih banyak domain logic dari aplikasi legacy yang belum dibangun ulang.

## Progress terbaru

- [x] Mekanisme schema sekarang sudah support migration bertahap, tidak lagi mentok di bootstrap awal saja.
- [x] Role dasar sekarang sudah dibedakan menjadi `superadmin`, `admin`, dan `proctor`.
- [x] Admin ruang/proktor sekarang sudah punya modul CRUD sendiri.
- [x] Kegiatan ujian sekarang sudah punya modul CRUD sendiri.
- [x] Kontrol ujian awal sekarang sudah bisa menyimpan:
  - kegiatan aktif
  - sesi aktif
  - token manual
  - lock login
  - resume timer
  - anti submit
  - anti newtab
- [x] Dashboard sekarang sudah menampilkan snapshot runtime dan lebih sadar role.
- [x] Login sekarang bisa memakai email atau username.
- [x] Monitoring status peserta dasar sekarang sudah ada.
- [x] Reset login peserta sekarang sudah ada.
- [x] Runtime peserta sekarang sudah punya tabel dan event log terpisah.
- [x] Dokumen operasional sekarang sudah bisa dicetak dari admin baru:
  - kode login proktor
  - kartu peserta
  - daftar hadir
  - berita acara
- [x] Import peserta via template CSV/XLS/XLSX sekarang sudah tersedia.
- [x] Export peserta ke format Moodle CSV sekarang sudah tersedia.
- [x] Modul Moodle integration read-only awal sekarang sudah tersedia.
- [x] Snapshot progress attempt Moodle sekarang sudah bisa dibaca dari `quiz_attempts`.
- [x] Purge/delete cache Moodle dari UI admin sekarang sudah tersedia.
- [x] Snapshot server ringan sekarang sudah tersedia dari halaman integrasi Moodle.
- [x] Modul hasil ujian internal sekarang sudah tersedia.
- [x] Export hasil ujian CSV dan Excel-compatible sekarang sudah tersedia.
- [x] Audit log operasional dasar sekarang sudah bisa dibuka dari UI admin.
- [x] Audit log sekarang sudah bisa difilter per operator/tanggal dan diexport ke CSV.
- [x] Seed demo operasional sekarang sudah tersedia lewat script opsional.
- [x] Smoke test sekarang sudah mengecek route admin inti termasuk dokumen.

## Aplikasi ini sebenarnya apa

Berdasarkan audit file legacy yang masih bisa dibaca, aplikasi ini bukan sekadar panel CRUD. Ini adalah panel operasional ujian CBT yang mendampingi Moodle untuk kebutuhan pelaksanaan ujian di server sekolah.

Fungsi utama yang berhasil teridentifikasi:

- Mengelola peserta ujian, ruang, dan kelompok sesi.
- Menyiapkan dan mencetak dokumen ujian:
  - kartu peserta
  - daftar hadir
  - berita acara
  - kode login proktor
- Mengaktifkan test yang sedang berjalan dan me-release token.
- Memantau status peserta:
  - aktif
  - sedang mengerjakan
  - belum submit
  - blocked
- Me-reset login/session peserta.
- Mengatur perilaku ujian:
  - lock login
  - resume timer
  - anti submit
  - anti newtab
- Mengelola data peserta dari beberapa sumber:
  - upload template Excel
  - sync Dapodik
  - export format Moodle
- Membaca status integrasi Moodle:
  - koneksi PostgreSQL
  - daftar user/course/quiz
  - ringkasan attempt quiz
- Mengunduh hasil ujian per test/mapel.
- Menjalankan utilitas server Moodle:
  - purge caches
  - delete caches
- Menampilkan status server ujian:
  - CPU
  - RAM
  - disk
  - status kegiatan/sekolah

## Bukti audit yang paling penting

File-file ini cukup menjelaskan arah domain aplikasi:

- `www/cbtadmin/application/views/admin/dashboard.php`
  Menunjukkan metrik peserta, ruang, sesi aktif, belum submit, dan status server.
- `www/cbtadmin/application/views/admin/status_ujian.php`
  Menunjukkan release token, daftar test aktif, dan pengaturan mapel.
- `www/cbtadmin/application/views/admin/status_peserta.php`
  Menunjukkan pemantauan status peserta ujian.
- `www/cbtadmin/application/views/admin/reset_login.php`
  Menunjukkan reset login/session peserta aktif.
- `www/cbtadmin/application/views/admin/peserta_listc.php`
  Menunjukkan upload template, sync Dapodik, update massal, export ke Moodle, dan reset data peserta.
- `www/cbtadmin/application/views/admin/hasil_ujian.php`
  Menunjukkan ekspor hasil ujian berdasarkan test dan mapel.
- `www/cbtadmin/application/views/admin/doc_proktor.php`
  Menunjukkan pencetakan kode login proktor lengkap dengan QR code.
- `www/cbtadmin/application/views/admin/tools.php`
  Menunjukkan fitur lock login, anti submit, anti newtab, resume timer, purge cache, dan ubah password.
- `www/cbtadmin/application/views/admin/status_broexam.php`
  Menunjukkan adanya mekanisme kode unlock yang kemungkinan terkait browser ujian atau app pendamping.
- `www/cbtadmin/application/helpers/cbtid_helper.php`
  Menegaskan bahwa ini adalah "CBT Administration for Moodle" dan memakai path Moodle `/home/ujian/www/moodle`.
- `www/cbtadmin/theme/js/dp_cbtadm.js`
  Menunjukkan endpoint AJAX untuk edit/hapus/reset peserta dan sync Dapodik.
- `www/cbtadmin/theme/js/dp_moodle.js`
  Menunjukkan block/unblock peserta.
- `www/cbtadmin/theme/js/status_tes.js`
  Menunjukkan reset status test ke default.
- `www/cbtadmin/theme/js/hasil_ujian.js`
  Menunjukkan alur pilih kategori, mapel, lalu export hasil.
- `www/cbtadmin/theme/js/dokumen.js`
  Menunjukkan alur cetak dan hapus dokumen ujian.

## Gap antara rebuild sekarang vs aplikasi legacy

Yang sudah ada:

- auth admin lokal
- room management
- exam session management
- participant management
- settings dasar

Yang belum ada, tetapi terlihat inti di aplikasi legacy:

- aktivasi test dan mapel aktif yang langsung membaca Moodle
- monitoring peserta real-time berbasis source of truth attempt Moodle
- hasil ujian yang langsung dibaca dari source of truth Moodle
- lock login global
- resume timer
- anti submit
- anti newtab
- browser/app unlock flow (`Broexam`)
- sync Dapodik
- dashboard status server yang lebih lengkap
- audit log operasional yang lebih kaya, lengkap, dan bisa diexport

## Hal yang dibutuhkan untuk rekonstruksi

### 1. Kejelasan workflow bisnis

- [ ] Definisikan alur sebelum ujian:
  - siapa input peserta
  - siapa buat ruang
  - siapa buat akun proktor
  - kapan token dirilis
- [ ] Definisikan alur saat ujian:
  - siapa memantau peserta
  - kapan reset login dipakai
  - kapan peserta di-block/unblock
  - siapa boleh mengubah test aktif
- [ ] Definisikan alur setelah ujian:
  - dokumen apa yang wajib dicetak
  - hasil apa yang perlu diunduh
  - apakah ada proses arsip

### 2. Model domain yang lebih lengkap

- [ ] Finalkan entitas utama:
  - sekolah/profil server
  - kegiatan ujian
  - ruang
  - sesi/kelompok sesi
  - admin/proktor ruang
  - peserta
  - kategori test
  - mapel/course Moodle
  - token release
  - status attempt peserta
  - dokumen cetak
  - pengaturan runtime ujian
- [ ] Putuskan mana yang jadi source of truth:
  - disimpan di admin baru
  - dibaca dari Moodle
  - dihitung dari attempt Moodle

### 3. Integrasi Moodle yang harus diputuskan

- [ ] Tentukan scope integrasi:
  - hanya deep-link ke Moodle
  - baca data user/course/quiz/attempt dari DB Moodle
  - tulis data user ke Moodle
  - operasi maintenance filesystem/cache Moodle
- [ ] Tentukan tabel Moodle mana yang akan dibaca untuk:
  - daftar mapel/course
  - quiz/test
  - user peserta
  - progress attempt
  - hasil ujian
- [ ] Tentukan apakah export ke format Moodle saja sudah cukup, atau perlu sinkronisasi langsung.

### 4. Dokumen dan output operasional

- [ ] Kumpulkan contoh dokumen yang benar-benar dipakai:
  - kartu peserta
  - daftar hadir
  - berita acara
  - kode login proktor
- [ ] Tentukan format final:
  - HTML print
  - PDF
  - ukuran kertas
  - field wajib
- [ ] Tentukan apakah QR code proktor wajib dipertahankan.

### 5. Import dan sinkronisasi data peserta

- [ ] Definisikan format import Excel yang baru.
- [ ] Putuskan apakah integrasi Dapodik akan:
  - dibangun ulang
  - ditunda
  - dihapus total
- [ ] Definisikan aturan generate username peserta Moodle.
- [ ] Definisikan relasi peserta ke ruang dan kelompok sesi.

### 6. Monitoring dan kontrol ujian

- [ ] Definisikan status peserta yang dibutuhkan di dashboard:
  - belum login
  - aktif
  - in progress
  - selesai
  - belum submit
  - blocked
- [ ] Definisikan aksi proktor yang harus tersedia:
  - reset login
  - block/unblock
  - pindah ruang
  - lihat histori aktivitas
- [ ] Tentukan apakah monitoring perlu near real-time:
  - polling biasa
  - refresh manual
  - WebSocket bukan prioritas awal

### 7. Runtime rules ujian

- [ ] Definisikan aturan token:
  - format token
  - masa berlaku
  - per test atau global
  - per ruang atau global
- [ ] Definisikan ulang fitur:
  - lock login
  - resume timer
  - anti submit
  - anti newtab
- [ ] Putuskan apakah `Broexam` atau browser lockdown masih dibutuhkan.
- [ ] Kalau iya, tentukan apakah akan:
  - integrasi dengan aplikasi existing
  - ganti pendekatan
  - drop fitur unlock code

### 8. Role dan keamanan

- [ ] Definisikan role matrix:
  - super admin
  - admin utama
  - admin ruang/proktor
- [ ] Tentukan batas akses per role:
  - view semua ruang
  - ubah test aktif
  - reset login
  - cetak dokumen
  - ubah setting sistem
- [ ] Tambahkan audit log untuk aksi sensitif.

### 9. Rekonstruksi teknis

- [x] Tambah modul `Proctors` atau `Room Admins`.
- [x] Tambah modul `Exam Control`.
- [x] Tambah modul `Participant Status`.
- [x] Tambah modul `Reset Login`.
- [x] Tambah modul `Documents`.
- [x] Tambah modul `Results Export`.
- [x] Tambah modul `Moodle Integration`.
- [x] Tambah modul `Runtime Settings`.
- [x] Tambah migrasi/schema yang lebih matang dari `base.sql` sekarang.
- [x] Tambah seed data demo yang representatif.
- [x] Tambah smoke test untuk alur admin inti.

## Unknown yang masih gelap karena legacy ionCube

- Schema database legacy yang persis.
- Nama tabel dan relasi asli yang dipakai controller/model lama.
- Cara hitung status peserta dan status attempt yang tepat.
- Mekanisme token release yang persis.
- Mekanisme unlock code `Broexam`.
- Detail integrasi cache purge Moodle dari app lama.
- Validasi bisnis yang tersembunyi di controller/model lama.

Artinya: untuk beberapa fitur, kita harus rekonstruksi berdasarkan perilaku yang terlihat di UI, bukan menyalin implementasi lama.

## Urutan kerja yang saya rekomendasikan

### Phase 1: fondasi yang wajib

- [ ] Rapikan schema baru untuk:
  - settings
  - rooms
  - proctors
  - sessions
  - participants
  - exam activity
  - runtime flags
- [ ] Tambahkan role dan permission dasar.
- [ ] Tambahkan audit log yang konsisten.

### Phase 2: operasional ujian minimum viable

- [ ] CRUD admin ruang/proktor.
- [ ] Aktivasi kegiatan ujian.
- [ ] Aktivasi test/mapel aktif.
- [ ] Release token sederhana.
- [x] Monitoring peserta dasar.
- [x] Reset login peserta.

### Phase 3: data dan integrasi

- [x] Import peserta via Excel.
- [x] Export peserta ke format Moodle.
- [x] Baca daftar course/quiz dari Moodle.
- [x] Baca progress attempt dari Moodle.

### Phase 4: dokumen dan hasil

- [x] Cetak kode login proktor.
- [x] Cetak kartu peserta.
- [x] Cetak daftar hadir.
- [x] Cetak berita acara.
- [x] Export hasil ujian.

### Phase 5: fitur lanjutan

- [ ] Lock login.
- [ ] Resume timer.
- [ ] Anti submit.
- [ ] Anti newtab.
- [ ] Keputusan final soal `Broexam` atau browser lockdown.
- [x] Purge/delete cache Moodle dari UI admin.

## Keputusan produk yang perlu segera diambil

- [ ] Apakah Dapodik tetap masuk scope?
- [ ] Apakah hasil ujian cukup diambil dari Moodle, atau perlu disimpan juga di admin baru?
- [ ] Apakah proktor harus punya login terpisah per ruang?
- [ ] Apakah token harus tetap dipertahankan?
- [ ] Apakah dokumen cetak wajib sama persis dengan legacy?
- [ ] Apakah browser lockdown masih jadi kebutuhan nyata?

## Catatan kerja untuk saya berikutnya

- Jangan menganggap parity dengan legacy bisa dicapai hanya dengan CRUD.
- Prioritas rekonstruksi harus mengikuti operasi ujian nyata di lapangan.
- Setiap fitur baru sebaiknya ditulis di app baru yang plain-text, bukan di file legacy ionCube.
- Kalau nanti ada keputusan bisnis yang membuang beberapa fitur legacy, `to_dos.md` ini harus dipangkas supaya backlog tetap realistis.
