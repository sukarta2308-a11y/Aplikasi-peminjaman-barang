APLIKASI PEMINJAMAN BARANG - PHP + MYSQL (LARAGON)

FITUR
- Dashboard jumlah total transaksi, sedang dipinjam, sudah kembali, dan terlambat.
- Tambah, edit, dan hapus data peminjaman.
- Tombol Kembali untuk mencatat pengembalian.
- Pencarian dan filter status.
- Status otomatis: transaksi baru = Dipinjam; tombol Kembali = Kembali.
- Validasi input, prepared statement PDO, dan token CSRF untuk aksi POST.

PERSYARATAN
- Laragon dengan Apache dan MySQL/MariaDB.
- PHP 8.0+ disarankan.
- Browser modern dan koneksi internet untuk memuat Bootstrap CDN.

CARA INSTALASI
1. Ekstrak folder aplikasi_peminjaman_barang ke:
   C:\laragon\www\
   Pastikan hasilnya:
   C:\laragon\www\aplikasi_peminjaman_barang\index.php

2. Jalankan Laragon, klik Start All.

3. Buka phpMyAdmin:
   http://localhost/phpmyadmin
   Login default Laragon umumnya user root, password kosong.

4. Aplikasi akan membuat tabel peminjaman secara otomatis saat pertama kali
   dijalankan. Untuk memasukkan dua data contoh, pilih tab Import di phpMyAdmin,
   pilih file database.sql dari folder aplikasi, lalu klik Import/Go.
   Alternatif: buka tab SQL dan jalankan isi database.sql.

5. Periksa konfigurasi database di:
   config/koneksi.php
   Default: host localhost, database db_peminjaman, user root, password kosong.

6. Buka aplikasi:
   http://localhost/aplikasi_peminjaman_barang/

PENGGUNAAN
- Dashboard: melihat ringkasan transaksi.
- Data Peminjaman: melihat, mencari, dan memfilter transaksi.
- Tambah Data: memasukkan transaksi baru.
- Edit: memperbarui data peminjaman.
- Kembali: klik tombol hijau untuk mencatat barang telah dikembalikan.
  Sistem mengisi tanggal_kembali dengan tanggal hari ini.
- Hapus: menghapus transaksi setelah konfirmasi.

CATATAN
- Contoh database.sql menyertakan dua data contoh. Hapus data contoh bila tidak diperlukan.
- Kolom tanggal_kembali dan kondisi_kembali akan terisi saat tombol Kembali ditekan.
- Status Terlambat ditampilkan berdasarkan rencana_kembali yang sudah lewat; nilai status di database tetap Dipinjam sampai barang dikembalikan.
- Aplikasi ini belum memakai login/role pengguna. Untuk penggunaan nyata di sekolah, tambahkan autentikasi dan batasi akses petugas/admin.
- Bootstrap dan Bootstrap Icons dimuat dari CDN; tampilan tanpa internet tetap berfungsi tetapi tanpa styling CDN dan ikon.
