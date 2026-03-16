Folder ini tidak lagi dipakai sebagai mekanisme utama bootstrap.

Deploy CBT Admin baru sekarang memakai bootstrap schema otomatis dari aplikasi:

- `application/hooks/BootstrapSchema.php`
- `application/schema/base.sql`

Kalau suatu saat ingin menaruh SQL manual untuk eksperimen first-boot MariaDB, file di folder ini tetap bisa dieksekusi otomatis oleh image MariaDB saat volume DB masih kosong.
