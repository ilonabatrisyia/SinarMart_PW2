# Aplikasi Kasir & Manajemen Stok — Toko Sinar Mart (Laravel PHP)

Proyek Sumatif Akhir Semester (SAS) Ganjil 2026/2027 — Pemrograman Web 2 (XI RPL).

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

## Cara Mengubah Logo Kiri Atas
- **Melalui Aplikasi (Direkomendasikan):** Login sebagai **Pemilik** (`pemilik`), buka menu **Pengguna & Logo** (atau klik ikon pensil di sebelah tulisan *Sinar Mart* di kiri atas), lalu unggah gambar logo baru (`PNG/JPG/SVG/WEBP`).
- **Secara Manual:** Letakkan file gambar bernama `logo.png` ke folder `public/images/logo.png`.

## Akun Uji (Password semua akun: `password123`)
| Peran | Nama | Username | Password |
| :--- | :--- | :--- | :--- |
| Pemilik | Ibu Sari | `pemilik` | `password123` |
| Kasir | Rina | `rina.kasir` | `password123` |
| Admin Gudang | Pak Budi | `gudang` | `password123` |

## Matriks Peran & Fitur (Aturan Bisnis 10)
| Fitur / Rute | Pemilik | Admin Gudang | Kasir |
| :--- | :---: | :---: | :---: |
| Dashboard Analitik / Operasional | ✅ | ✅ | ✅ |
| Kelola Data Barang & Stok (`/barang`) | ✅ | ✅ | ❌ |
| Catat Penerimaan Barang (`/penerimaan`) | ✅ | ✅ | ❌ |
| Verifikasi Penerimaan Setujui/Tolak | ✅ | ❌ | ❌ |
| Layar Kasir POS & Cetak Struk (`/pos`) | ✅ | ❌ | ✅ |
| Status Transaksi & Audit Log (`/transaksi`) | ✅ | ❌ | ✅ |
| Pengajuan Retur Barang (`/retur`) | ✅ | ❌ | ✅ |
| Persetujuan Retur Barang | ✅ | ❌ | ❌ |
| Buka / Tutup Shift & Laporan (`/shift`) | ✅ | ❌ | ✅ |
| Pemasok (`/pemasok`) | ✅ | ✅ | ❌ |
| Pengguna & Pengaturan Logo (`/pengguna`) | ✅ | ❌ | ❌ |

## Daftar 10 Kasus Uji (Tugas 5)
1. **Login & Hash Password:** Login menggunakan `rina.kasir` / `password123` berhasil masuk ke Dashboard Kasir.
2. **Pembatasan Hak Akses (Role):** Login sebagai `gudang` lalu mengakses `/pos` atau `/pengguna` ditolak (HTTP 403).
3. **Validasi Harga Barang (Aturan 1):** `gudang` menginput harga jual < harga beli ditolak sistem; `pemilik` diizinkan.
4. **Nonaktifkan Barang (Bukan Hapus):** Klik `Nonaktifkan` pada barang di `/barang`, barang berubah status `Nonaktif` dan tidak muncul di POS.
5. **Penerimaan Menunggu Verifikasi:** `gudang` mencatat faktur baru (22 baik, 2 rusak) -> stok barang belum bertambah sebelum disetujui Pemilik.
6. **Verifikasi Penerimaan oleh Pemilik:** `pemilik` klik `Setujui (+22)` -> stok bertambah tepat 22 (bukan 24), dan tercatat di `jejak_perubahan`.
7. **Diskon Otomatis 5% & Tolak Tunai Kurang (Aturan 3 & 4):** Transaksi subtotal Rp119.000 otomatis diskon 5% (-Rp5.950) menjadi Rp113.050; bayar tunai Rp100.000 ditolak.
8. **Deteksi Duplikat & Kunci Transaksi Lunas (Aturan 6):** Transaksi nominal sama berdekatan ditandai `diduga_duplikat`; tidak ada tombol hapus/ubah, hanya `Catat Alasan` ke Audit Log.
9. **Retur Barang (Aturan 7):** Retur `RET-20261205-01` (≤ 2 hari); jika `layak_jual = false` dan disetujui Pemilik, stok tidak bertambah.
10. **Tutup Shift & Selisih (Aturan 9):** Satu kasir hanya bisa membuka 1 shift aktif; setelah ditutup, shift `terkunci = true` dan selisih kas tercatat.
