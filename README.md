# Toko Sinar Mart (Laravel PHP)

Proyek Sumatif Akhir Semester (SAS) Ganjil 2026/2027, Pemrograman Web 2 (XI RPL).

## Cara Instalasi
1. Buat project Laravel 11 baru (atau salin seluruh isi folder ini ke dalam project Laravel Anda):
   ```bash
   composer create-project laravel/laravel toko-sinar-mart
   ```
2. Salin isi folder ini (`app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `routes/`) ke dalam root project Laravel tersebut.
3. Atur file `.env` untuk koneksi database MySQL (`DB_DATABASE=toko_sinar_mart`).
4. Jalankan migrasi dan seeder data uji:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
5. Buka `http://127.0.0.1:8000`.

## Akun Uji (Password semua akun: `password123`)
| Peran | Nama | Username | Password |
| :--- | :--- | :--- | :--- |
| Pemilik | Ibu Sari | `pemilik` | `password123` |
| Kasir | Rina | `rina.kasir` | `password123` |
| Admin Gudang | Pak Budi | `gudang` | `password123` |
