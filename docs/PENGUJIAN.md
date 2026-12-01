# Panduan Pengujian Manual

Gunakan database `pengaduan_sekolah` hasil impor SQL dan browser lokal. Untuk pengujian kepemilikan lintas akun, buat pelapor kedua melalui menu Admin.

| Pengujian | Langkah | Hasil yang diharapkan |
| --- | --- | --- |
| Login Pelapor/Petugas/Admin | Login dengan akun demo | Dashboard sesuai role |
| Password salah | Masukkan kata sandi salah | Pesan generik, tetap di login |
| Logout | Tekan ikon keluar | Session berakhir dan kembali ke login |
| Buat pengaduan | Sebagai Pelapor, isi kategori/judul/deskripsi | Tersimpan dengan status Baru |
| Nomor dan tanggal otomatis | Periksa daftar/detail | Nomor PGD-YYYYMM-urutan unik; tanggal waktu server |
| Validasi pengaduan | Kosongkan kategori/judul atau isi terlalu pendek | Pengaduan tidak tersimpan, pesan validasi tampil |
| Batas data Pelapor | Akses ID pengaduan milik pelapor lain | Tidak ditemukan/tidak dapat dibaca |
| Daftar Petugas | Masuk sebagai Petugas | Semua pengaduan dan nama pelapor terlihat |
| Perbarui status | Ubah status di detail Petugas | Status baru tersimpan dan terlihat oleh Pelapor |
| Kelola akun | Admin tambah/edit akun, termasuk password baru | Data tersimpan, password baru dapat dipakai login |
| Pembatasan role | Pelapor buka `/admin`/`/petugas`; Petugas buka `/admin` | Respons akses ditolak, endpoint tetap terlindungi |
| CSRF | Kirim form perubahan tanpa token | Ditolak dengan respons sesi formulir kedaluwarsa |

## Hasil smoke test lingkungan XAMPP

- SQL berhasil diimpor pada MariaDB 10.4.32; tabel sesuai jobsheet dan akun demo tersedia.
- Login Pelapor dan dashboard berhasil (HTTP 200); Pelapor membuka `/admin` menerima HTTP 403.
- Pengaduan berhasil tersimpan sebagai `PGD-202612-000001`, status awal `Baru`.
- Login Petugas dan dashboard berhasil; status pengaduan berubah menjadi `Diproses`.
- Login Admin/dashboard berhasil dan akun baru berhasil disimpan.
- Lint seluruh file PHP: tidak ada syntax error.
