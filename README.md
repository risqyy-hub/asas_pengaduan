# Sistem Pengaduan Layanan Sekolah

Aplikasi web PHP Native untuk mengelola pengaduan layanan sekolah dengan tiga role: Pelapor, Petugas, dan Admin. Tampilan menggunakan Aqua Glass UI, responsif untuk desktop dan ponsel.

## Teknologi

- PHP Native 8.0+ (PDO, session, `password_hash` / `password_verify`)
- MySQL atau MariaDB dengan InnoDB dan `utf8mb4`
- HTML5, CSS3, JavaScript, Bootstrap Icons
- XAMPP atau Laragon; database dapat dikelola melalui phpMyAdmin

## Persyaratan

- XAMPP/Laragon dengan Apache, PHP 8+, MySQL/MariaDB berjalan.
- Ekstensi PHP `pdo_mysql` dan `mbstring` aktif.
- Apache `mod_rewrite` disarankan untuk URL tanpa `index.php` (fallback URL dengan `index.php` juga didukung).

## Instalasi di XAMPP

1. Salin folder proyek ke `C:\xampp\htdocs\pengaduan_sekolah`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih **Import**, pilih `database/pengaduan_sekolah.sql`, lalu klik **Import**. SQL menyesuaikan tabel `pengaduan_sekolah` dengan skema jobsheet dan mengisi kategori serta akun demo. **Perhatian:** SQL ini mengganti tabel lama `users`, `categories`, `complaints`, dan `complaint_logs` dalam database bernama sama. Cadangkan data lebih dulu bila berisi informasi yang ingin dipertahankan.
5. Buka `app/config/database.php`. Nilai bawaan adalah host `127.0.0.1`, port `3306`, database `pengaduan_sekolah`, user `root`, password kosong, sesuai konfigurasi XAMPP standar.
6. Bila konfigurasi berbeda, isi environment variable `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASS`. Environment variable memiliki prioritas atas nilai bawaan.
7. Buka `http://localhost/pengaduan_sekolah/public/`.

### URL bila Apache rewrite belum aktif

Gunakan `http://localhost/pengaduan_sekolah/public/index.php/login`. Jika URL cantik tidak bekerja, aktifkan `mod_rewrite`, izinkan `AllowOverride All` untuk DocumentRoot, lalu restart Apache. Alternatif paling mudah adalah menjadikan folder `public` sebagai document root/virtual host.

### Laragon

Letakkan folder proyek dalam direktori `www` Laragon, impor SQL melalui phpMyAdmin, sesuaikan environment variable database bila diperlukan, lalu akses folder `public` proyek.

## Akun demo

| Role | Username | Password |
| --- | --- | --- |
| Admin | `admin` | `Admin123!` |
| Petugas | `petugas` | `Petugas123!` |
| Pelapor | `pelapor` | `Pelapor123!` |

Password demo hanya untuk demonstrasi lokal. Password seed di database sudah disimpan sebagai hash bcrypt, bukan teks biasa. Ganti password untuk pemakaian nyata.

## Logo sekolah

Simpan file logo SMK sebagai `public/assets/img/logo-smk.png`. Login dan sidebar akan menampilkannya otomatis. Ukuran dan posisi logo sudah dibatasi agar sesuai dengan layout desktop dan ponsel.

## Fitur role

### Pelapor

- Dashboard statistik pengaduan milik sendiri.
- Membuat pengaduan dengan kategori, judul, dan deskripsi.
- Nomor `PGD-YYYYMM-000001` dan tanggal server dibuat otomatis.
- Melihat daftar, detail, dan status pengaduannya sendiri.

### Petugas

- Dashboard ringkasan dan daftar semua pengaduan.
- Melihat pelapor, kategori, isi, dan tanggal pengaduan.
- Memperbarui status menjadi Baru, Diproses, atau Selesai.

### Admin

- Dashboard jumlah pengguna per role dan ringkasan status pengaduan.
- Menambah akun dan mengubah nama, username, role, serta password (opsional saat edit).
- Admin tidak memiliki endpoint untuk mengubah status pengaduan.

## Keamanan dan konsistensi

- PDO prepared statements dan error database tidak ditampilkan kepada pengguna.
- Password di-hash dengan `password_hash()` dan diperiksa `password_verify()`.
- Session diregenerasi setelah login; logout menggunakan POST dan menghapus session.
- Pemeriksaan role berlaku di setiap route, bukan sekadar menyembunyikan menu.
- Token CSRF untuk setiap form yang mengubah data.
- Output view di-escape dengan `htmlspecialchars()`.
- Pelapor mengambil detail pengaduan dengan pembatasan `user_id` pada query.
- Penyimpanan pengaduan memakai transaction; nomor urut bulanan mendapat batasan unique key.
- File aplikasi, view, konfigurasi, dan storage diberi `.htaccess` untuk menolak akses langsung melalui Apache.

## Struktur folder

```text
pengaduan_sekolah/
├── app/
│   ├── config/database.php
│   ├── controllers/          # ruang untuk pemisahan controller lanjutan
│   ├── core/                 # ruang komponen inti lanjutan
│   ├── helpers/helpers.php
│   ├── middleware/auth.php
│   └── models/{Complaint,User}.php
├── database/pengaduan_sekolah.sql
├── docs/                     # dokumentasi pendukung
├── public/
│   ├── assets/{css,js,img,icons}/
│   └── index.php              # front controller dan router
├── resources/views/
│   ├── admin/
│   ├── auth/
│   ├── errors/
│   ├── layouts/
│   ├── pelapor/
│   └── petugas/
├── storage/logs/              # log internal, tidak untuk akses web
├── .htaccess
└── README.md
```

## Checklist demonstrasi jobsheet

1. Login dengan ketiga akun demo; uji password salah dan logout.
2. Sebagai Pelapor, buat pengaduan dan periksa nomor/tanggal di daftar serta detail.
3. Masuk sebagai Petugas, buka pengaduan tersebut dan coba ketiga status.
4. Masuk lagi sebagai Pelapor dan pastikan status terbaru terlihat.
5. Sebagai Admin, tambah akun, edit nama/role, lalu ganti password dan uji login akun.
6. Coba buka `/petugas` atau `/admin` sebagai Pelapor dan `/admin` sebagai Petugas; aplikasi menolak akses.
7. Uji ID detail yang tidak dimiliki Pelapor; detail tidak ditampilkan.

## Catatan pengujian

Seluruh file PHP telah diperiksa dengan `php -l`. SQL sudah diimpor dan diuji pada MariaDB XAMPP; alur HTTP diuji pada server PHP lokal. Lihat `docs/PENGUJIAN.md`.
