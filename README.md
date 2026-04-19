# Manajemen Produk (CRUD Laravel)

## Deskripsi
Project ini adalah aplikasi CRUD (Create, Read, Update, Delete) sederhana menggunakan Laravel untuk mengelola data produk.

## Fitur
- Tambah produk
- Lihat produk
- Edit produk
- Hapus produk

## Teknologi
- PHP
- Laravel
- MySQL
- Bootstrap

## Struktur Data
- nama (string)
- harga (integer)
- deskripsi (text)

## Cara Install
1. Clone project
2. Jalankan:
   composer install
3. Copy file .env:
   cp .env.example .env
4. Atur database di file .env
5. Generate key:
   php artisan key:generate
6. Jalankan migration:
   php artisan migrate
7. Jalankan server:
   php artisan serve

## Akses
Buka di browser:
http://localhost:8000/produk

## Catatan
- Project ini menggunakan validasi input pada form
- Menggunakan Bootstrap untuk tampilan
- Mendukung operasi CRUD lengkap
