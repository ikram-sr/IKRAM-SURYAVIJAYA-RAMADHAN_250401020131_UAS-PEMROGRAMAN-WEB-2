# Jendela Ilmu - Perpustakaan Buku Digital (FINAL)

Aplikasi tugas Pemrograman Web berbasis **CodeIgniter 3.1.13** dan **MySQL/MariaDB**.

## Fitur
- CRUD buku (Create, Read, Update, Delete)
- Login/logout admin dan penanganan Session
- Flash message berbasis Session
- Searching: judul, penulis, ISBN, kategori, penerbit
- Pagination katalog dan halaman admin
- Validasi form server-side
- CSRF protection
- Katalog publik dan detail buku
- UI responsif dengan identitas **Jendela Ilmu**

## Perbaikan final
- Branding seluruh aplikasi menggunakan **Jendela Ilmu**.
- Database menggunakan nama `jendela_ilmu`.
- Base URL default: `http://localhost/jendela-ilmu/`.
- Session CodeIgniter disimpan ke `application/cache/sessions` agar kompatibel dengan XAMPP di macOS.

## Menjalankan di XAMPP macOS
1. Hapus/rename project lama jika sudah tidak dipakai.
2. Ekstrak folder `jendela-ilmu` ke `/Applications/XAMPP/xamppfiles/htdocs/`.
3. Jalankan Apache dan MySQL pada XAMPP.
4. Buka `http://localhost/phpmyadmin` lalu import `database.sql`.
5. Buka `http://localhost/jendela-ilmu/`.
6. Login admin di `http://localhost/jendela-ilmu/index.php/login`.

## Akun demo
- Username: `admin`
- Password: `admin123`

## Konfigurasi database default XAMPP
- Host: `127.0.0.1`
- Username: `root`
- Password: kosong
- Database: `jendela_ilmu`
- Driver: `mysqli`

Jika MySQL lokal Anda menggunakan password atau port berbeda, sesuaikan `application/config/database.php`.

## Session macOS
Project sudah menggunakan:

```php
$config['sess_driver'] = 'files';
$config['sess_save_path'] = APPPATH.'cache/sessions';
```

Folder `application/cache/sessions` sudah disertakan dengan permission writable. Jika pada Mac Anda tetap muncul error session, jalankan:

```bash
sudo chmod 777 /Applications/XAMPP/xamppfiles/htdocs/jendela-ilmu/application/cache/sessions
```

Kemudian restart Apache.
