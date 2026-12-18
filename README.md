# User Management System - Local REST API

Aplikasi latihan PHP Native dan MySQL untuk mengelola pengguna melalui dashboard dan REST API JSON. Antarmuka menggunakan HTML, CSS, JavaScript Vanilla, dan Fetch API.

## Persiapan XAMPP

1. Salin folder proyek `data_api` ke `C:\xampp\htdocs\data_api`.
2. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, pilih `database/database.sql`, lalu jalankan import. Database `data_api` dan tabel `users` akan dibuat.
5. Jika konfigurasi MySQL berbeda dari bawaan XAMPP, sesuaikan `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS` di `config.php`.

Konfigurasi bawaan memakai host `localhost`, database `data_api`, pengguna `root`, dan password kosong. Jangan gunakan konfigurasi bawaan tersebut untuk server publik.

## Menjalankan aplikasi

Buka [http://localhost/data_api/](http://localhost/data_api/) di browser. Data awal dapat diambil dengan tombol **Import API**. Import berulang tidak menggandakan ID yang sudah ada dan tidak menimpa data lokal.

Dashboard mengambil daftar dari `data_json.php` dengan Fetch API. Pencarian mencocokkan nama, username, email, dan teks alamat (termasuk kota). Halaman menampilkan maksimal 15 baris.

## Endpoint REST API

Semua endpoint berada di bawah `http://localhost/data_api/api/users.php` dan menghasilkan JSON. Daftar mendukung parameter `page`, `limit` (maksimal 15), dan `search`.

| Metode | URL | Keterangan |
| --- | --- | --- |
| GET | `/api/users.php` | Daftar pengguna |
| GET | `/api/users.php?id=1` | Satu pengguna berdasarkan ID |
| POST | `/api/users.php` | Tambah pengguna |
| PUT | `/api/users.php?id=1` | Perbarui pengguna |
| DELETE | `/api/users.php?id=1` | Hapus pengguna |

Contoh URL daftar dengan pencarian dan pagination:

`http://localhost/data_api/api/users.php?search=London&page=1&limit=15`

Contoh body JSON untuk POST dan PUT:

```json
{
  "name": "Andi Pratama",
  "username": "andi.pratama",
  "email": "andi@example.com",
  "address": {
    "street": "Jl. Merdeka",
    "suite": "No. 12",
    "city": "Bandung",
    "zipcode": "40115"
  }
}
```

Contoh pengujian memakai cURL:

```bash
curl "http://localhost/data_api/api/users.php"
curl -X POST "http://localhost/data_api/api/users.php" -H "Content-Type: application/json" -d '{"name":"Andi Pratama","username":"andi.pratama","email":"andi@example.com","address":{"street":"Jl. Merdeka","suite":"No. 12","city":"Bandung","zipcode":"40115"}}'
curl -X PUT "http://localhost/data_api/api/users.php?id=11" -H "Content-Type: application/json" -d '{"name":"Andi P.","username":"andi.pratama","email":"andi@example.com","address":{"street":"Jl. Merdeka","suite":"No. 12","city":"Bandung","zipcode":"40115"}}'
curl -X DELETE "http://localhost/data_api/api/users.php?id=11"
```

ID `11` pada contoh PUT/DELETE hanya contoh; gunakan ID yang dikembalikan response POST. Endpoint daftar kompatibel untuk tugas praktik tetap tersedia di `http://localhost/data_api/data_json.php`.

## Response JSON

Response daftar memakai bentuk berikut. Untuk satu pengguna, `data` berisi satu objek dan properti `address` tetap berupa objek JSON.

```json
{
  "success": true,
  "message": "Data pengguna berhasil diambil.",
  "data": [],
  "pagination": {
    "page": 1,
    "limit": 15,
    "total": 0,
    "pages": 1
  }
}
```

## Uji fitur

1. Pastikan tabel `users` terlihat di phpMyAdmin.
2. Tekan **Import API**, lalu pastikan jumlah pengguna pada dashboard berubah.
3. Cari nama atau kota, lalu coba tombol pagination jika jumlah hasil lebih dari 15.
4. Tambahkan pengguna, edit melalui tombol pensil, lalu hapus melalui tombol tempat sampah.
5. Uji REST API dengan contoh cURL di atas dan periksa response JSON serta status HTTP.
6. Untuk memeriksa sintaks PHP dari terminal XAMPP, jalankan `php -l` pada file PHP. Contoh: `C:\xampp\php\php.exe -l api\users.php`.

## Catatan

- PHP PDO MySQL harus aktif. Ekstensi cURL dianjurkan untuk import; aplikasi memakai HTTP stream PHP jika cURL tidak tersedia.
- Import membutuhkan akses internet dari komputer yang menjalankan Apache.
- Endpoint ini dibuat untuk latihan lokal dan tidak memiliki autentikasi/otorisasi. Jangan membuka server latihan ini ke jaringan publik tanpa menambahkan kontrol akses dan perlindungan yang sesuai.