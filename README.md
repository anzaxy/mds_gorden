# MDS GORDEN - Company Profile (CodeIgniter 3.1.13)

Website company profile mobile-first: PHP, MySQL, Bootstrap 5.3 (lokal, tanpa CDN), CodeIgniter 3.

## Instalasi di XAMPP
1. Jalankan **Apache** dan **MySQL** di XAMPP (aktifkan `mod_rewrite`, bawaan XAMPP sudah aktif).
2. Ekstrak folder `MDS_GORDEN` ke `C:\xampp\htdocs\`.
3. Buka `http://localhost/phpmyadmin`, lalu **Import** file `database/db_mds_gorden.sql`
   (otomatis membuat database `db_mds_gorden`). Atau buat database kosong bernama `db_mds_gorden`, lalu import ke dalamnya.
4. Jika MySQL Anda memakai password/user lain, ubah `application/config/database.php`
   (default: user `root`, password kosong, database `db_mds_gorden`).
5. Buka website: `http://localhost/MDS_GORDEN/`

Base URL terdeteksi otomatis, jadi nama folder boleh diganti.

## Admin
- URL: `http://localhost/MDS_GORDEN/admin`
- Username: `admin`
- Password: `admin123`  (segera ganti di menu **Info Perusahaan > Ganti password admin**)

Fitur admin: dashboard, produk (tambah/edit/hapus + foto), kategori, galeri, pesan dari formulir kontak, info perusahaan (nama, tagline, profil, alamat, WhatsApp, email, jam operasional).

## Catatan
- Foto diunggah ke `uploads/products` dan `uploads/gallery` (JPG/PNG/WEBP maks. 3 MB, otomatis diperkecil bila lebih dari 1200 px). Folder harus bisa ditulis.
- Produk contoh di database hanyalah placeholder tanpa foto dan harga. Ubah atau hapus lewat admin.
- Halaman Layanan berisi ringkasan umum berdasarkan profil usaha; ubah teksnya di `application/views/public/layanan.php`.
- Email dan jam operasional dikosongkan; isi lewat admin agar tampil di halaman Kontak.
- Untuk dipublikasikan online: ubah `ENVIRONMENT` di `index.php` menjadi `production`, ganti password admin, dan ganti `encryption_key` di `application/config/config.php`.
- Pesan formulir kontak tidak dikirim lewat email; pesan tersimpan di admin (menu Pesan).
