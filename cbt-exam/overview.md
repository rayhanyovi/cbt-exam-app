# Overview `cbt-exam`

## Ringkasan cepat

- Project ini adalah instalasi Moodle penuh di `www/moodle`.
- Data runtime ada di `www/moodledata`, jadi repository ini bukan cuma source code tapi juga membawa state aplikasi/file storage.
- Versi Moodle yang terdeteksi: `3.9.18+ (Build: 20230105)` dari branch `39`.
- Custom utama yang langsung terlihat ada pada tema `theme_aioboost` dan beberapa plugin tambahan di question type.

## Struktur penting

- `www/moodle`
  Source code Moodle.
- `www/moodledata`
  Data upload, cache, trashdir, session/runtime storage. Biasanya folder ini tidak ideal untuk sering disentuh saat coding kecuali memang sedang investigasi file data.
- `www/moodle/config.php`
  Konfigurasi utama Moodle.
- `www/moodle/theme/aioboost`
  Tema custom/override yang paling menonjol.
- `www/moodle/question/type/{essayautograde,kprime,mtf,multichoiceset}`
  Plugin tipe soal tambahan di luar set soal dasar Moodle.

## Temuan konfigurasi

- Database memakai PostgreSQL (`pgsql`) dengan prefix tabel `mdl_`.
- Port DB diset ke `6432`.
- Session memakai Redis (`\core\session\redis`) di `127.0.0.1:6379`.
- `wwwroot` dibentuk dinamis dari `HTTP_HOST` plus `config-ca.php`.
- `dataroot` di config menunjuk ke `/home/ujian/www/moodledata`, yang berarti path runtime server Linux berbeda dari workspace lokal Windows ini.
- Permission direktori diset `0777`, patut dicatat sebagai concern operasional/security.

## Area custom yang paling relevan

### 1. Theme `aioboost`

- Basisnya tampak sebagai turunan/varian dari Boost, tapi tidak memakai parent theme secara langsung (`$THEME->parents = [];`).
- File penting:
  - `www/moodle/theme/aioboost/config.php`
  - `www/moodle/theme/aioboost/lib.php`
  - `www/moodle/theme/aioboost/settings.php`
  - `www/moodle/theme/aioboost/layout/`
  - `www/moodle/theme/aioboost/templates/`
  - `www/moodle/theme/aioboost/scss/`
- Versi plugin theme: `2020061500`.
- Kemungkinan besar perubahan UI/UX Moodle sebaiknya dimulai dari sini.

### 2. Plugin question type tambahan

- `essayautograde`
- `kprime`
- `mtf`
- `multichoiceset`

Plugin-plugin ini penting kalau ada perubahan yang menyentuh bank soal, rendering soal, atau perilaku penilaian.

## Tooling / build

- Ada `package.json` di root Moodle.
- Tooling front-end memakai Grunt + Babel + Sass.
- Requirement Node yang tertulis: `>=16.14.0 <17`.
- Ini menandakan perubahan pada AMD JS / SCSS Moodle kemungkinan perlu proses build, bukan edit file hasil jadi saja.

## Batasan dan cara kerja aman

- Folder `moodledata` sangat besar dan berisi data operasional; hindari pencarian global tanpa filter karena noise-nya tinggi.
- Saat mencari source, sebaiknya fokus ke `www/moodle` dan abaikan `www/moodledata`.
- Jika nanti kita perlu debug perilaku aplikasi, cek apakah isu berasal dari:
  - core Moodle,
  - theme `aioboost`,
  - plugin question type tambahan,
  - atau data/config environment.

## Rekomendasi titik masuk saat bekerja nanti

- UI/login/layout: `www/moodle/theme/aioboost`
- Konfigurasi environment: `www/moodle/config.php`
- Fitur ujian/quiz: `www/moodle/mod/quiz`
- Jenis soal khusus: `www/moodle/question/type/*`
- Integrasi lokal tambahan: cek `www/moodle/local` jika nanti ditemukan plugin custom baru, walau saat ini belum terlihat plugin lokal spesifik.

## Catatan penting untuk saya ke depan

- Asumsikan ini adalah Moodle production-like checkout, bukan repo source bersih.
- Jangan perlakukan `moodledata` sebagai source code.
- Kalau ada perubahan tampilan, cek dulu apakah override ada di `aioboost` sebelum menyentuh core theme.
- Kalau ada bug terkait soal, selalu cek apakah hanya terjadi pada question type plugin tambahan.
