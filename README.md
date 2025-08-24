# Desa Admin (PHP + MySQL, InfinityFree-ready)

Template website **Admin Desa** sederhana (tanpa framework) dengan fitur dasar:
- Login & Manajemen Pengguna (role: `admin`, `operator`)
- Data Warga (CRUD)
- Surat Menyurat (CRUD) — jenis_surat, tanggal, keterangan, relasi ke warga
- Pengumuman (CRUD)
- Laporan Keuangan (CRUD) — pemasukan, pengeluaran, saldo otomatis
- Dashboard ringkas

## Fitur Teknis
- PHP 7/8 kompatibel, MySQLi + prepared statements
- Struktur file sederhana: `index.php`, `dashboard.php`, dll
- Bootstrap 5 via CDN (tidak perlu build tool)
- Aman dasar: session, password hash (password_hash), CSRF sederhana

## Cara Deploy di InfinityFree
1. Buat akun & domain (misal: `simdesa.infinityfreeapp.com`).
2. Buat **MySQL Database** di Control Panel → catat `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_HOST`.
3. Import schema:
   - Buka **phpMyAdmin** → pilih database → Import → unggah `db.sql`.
4. Edit `config.php`:
   ```php
   define('DB_HOST','sqlXXX.infinityfree.com');
   define('DB_USER','your_user');
   define('DB_PASS','your_pass');
   define('DB_NAME','your_db');
   define('BASE_URL','/'); // atau '/public/' sesuai folder
   ```
5. Unggah semua file ke `htdocs` lewat File Manager/FTP.
6. Login awal:
   - email: `admin@desa.local`
   - password: `admin123` (segera ganti di Menu Users).

## Struktur Tabel (ringkas)
- `users(id, nama, email, password_hash, role, created_at)`
- `warga(id, nik, nama, alamat, tgl_lahir, pekerjaan, created_at)`
- `surat(id, jenis_surat, tanggal, warga_id, keterangan, created_at)`
- `pengumuman(id, judul, isi, tanggal, created_at)`
- `keuangan(id, bulan, tahun, pemasukan, pengeluaran, saldo, created_at)`

> Catatan: Template ini untuk edukasi/prototipe. Perkuat validasi, sanitasi input, dan kontrol akses sebelum produksi.
