<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\DetailPenerimaan;
use App\Models\DetailTransaksi;
use App\Models\JejakPerubahan;
use App\Models\Pemasok;
use App\Models\Penerimaan;
use App\Models\Pengaturan;
use App\Models\Pengguna;
use App\Models\Retur;
use App\Models\Shift;
use App\Models\Transaksi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Pengaturan::current();

        $pemilik = Pengguna::create([
            'nama' => 'Ibu Sari',
            'username' => 'pemilik',
            'password_hash' => Hash::make('password123'),
            'peran' => 'pemilik',
            'aktif' => true,
        ]);

        $kasir = Pengguna::create([
            'nama' => 'Rina',
            'username' => 'rina.kasir',
            'password_hash' => Hash::make('password123'),
            'peran' => 'kasir',
            'aktif' => true,
        ]);

        $gudang = Pengguna::create([
            'nama' => 'Pak Budi',
            'username' => 'gudang',
            'password_hash' => Hash::make('password123'),
            'peran' => 'admin_gudang',
            'aktif' => true,
        ]);

        $barangs = [
            ['kode' => 'B001', 'nama' => 'Beras 5 kg', 'kategori' => 'Sembako', 'satuan' => 'karung', 'harga_beli' => 62000, 'harga_jual' => 68000, 'stok' => 40, 'stok_minimum' => 10],
            ['kode' => 'B002', 'nama' => 'Minyak 1 L', 'kategori' => 'Sembako', 'satuan' => 'botol', 'harga_beli' => 16000, 'harga_jual' => 18000, 'stok' => 60, 'stok_minimum' => 15],
            ['kode' => 'B003', 'nama' => 'Teh Botol', 'kategori' => 'Minuman', 'satuan' => 'botol', 'harga_beli' => 3800, 'harga_jual' => 5000, 'stok' => 120, 'stok_minimum' => 24],
            ['kode' => 'B004', 'nama' => 'Air Mineral 600 ml', 'kategori' => 'Minuman', 'satuan' => 'botol', 'harga_beli' => 2000, 'harga_jual' => 3000, 'stok' => 10, 'stok_minimum' => 24],
            ['kode' => 'B005', 'nama' => 'Gula 1 kg', 'kategori' => 'Sembako', 'satuan' => 'bungkus', 'harga_beli' => 14000, 'harga_jual' => 16000, 'stok' => 8, 'stok_minimum' => 12],
        ];
        foreach ($barangs as $b) {
            Barang::create($b);
        }

        $p1 = Pemasok::create(['nama' => 'PT Tirta Segar', 'kontak' => '0812-3456-7890']);
        $p2 = Pemasok::create(['nama' => 'UD Makmur', 'kontak' => '0813-9876-5432']);
        $p3 = Pemasok::create(['nama' => 'CV Sumber Makmur', 'kontak' => '0811-2233-4455']);

        $pen = Penerimaan::create([
            'no_faktur' => 'INV-20261205-01',
            'pemasok_id' => $p1->id,
            'tanggal' => '2026-12-05',
            'status_verifikasi' => 'menunggu',
            'status_bayar' => 'belum_lunas',
            'jatuh_tempo' => '2026-12-19',
            'dibuat_oleh' => $gudang->id,
        ]);

        DetailPenerimaan::create([
            'penerimaan_id' => $pen->id,
            'kode_barang' => 'B004',
            'jumlah_faktur' => 24,
            'jumlah_baik' => 22,
            'jumlah_rusak' => 2,
            'catatan' => '2 botol penyok/segel terbuka',
        ]);

        $shiftRina = Shift::create([
            'kasir_id' => $kasir->id,
            'waktu_buka' => '2026-12-05 07:00:00',
            'waktu_tutup' => '2026-12-05 14:00:00',
            'modal_awal' => 200000,
            'uang_fisik' => 308050,
            'selisih' => -5000,
            'terkunci' => true,
            'kas_kecil' => 5000,
            'catatan_kas_kecil' => 'ambil Rp5.000',
            'catatan_klarifikasi' => 'Ada catatan "ambil Rp5.000" tanpa waktu, tujuan, atau persetujuan pemilik.',
        ]);

        Transaksi::create([
            'no_transaksi' => 'TRX-20261205-0006',
            'kunci_idempoten' => 'key-0006',
            'shift_id' => $shiftRina->id,
            'waktu' => '2026-12-05 09:52:14',
            'subtotal' => 100000,
            'diskon' => 0,
            'total' => 100000,
            'metode_bayar' => 'qris',
            'nominal_bayar' => 100000,
            'kembalian' => 0,
            'status' => 'lunas',
        ]);

        $trx7 = Transaksi::create([
            'no_transaksi' => 'TRX-20261205-0007',
            'kunci_idempoten' => 'key-0007',
            'shift_id' => $shiftRina->id,
            'waktu' => '2026-12-05 10:14:10',
            'subtotal' => 119000,
            'diskon' => 5950,
            'total' => 113050,
            'metode_bayar' => 'tunai',
            'nominal_bayar' => 120000,
            'kembalian' => 6950,
            'status' => 'lunas',
        ]);
        DetailTransaksi::create(['transaksi_id' => $trx7->id, 'kode_barang' => 'B001', 'jumlah' => 1, 'harga_satuan' => 68000, 'harga_beli' => 62000]);
        DetailTransaksi::create(['transaksi_id' => $trx7->id, 'kode_barang' => 'B002', 'jumlah' => 2, 'harga_satuan' => 18000, 'harga_beli' => 16000]);
        DetailTransaksi::create(['transaksi_id' => $trx7->id, 'kode_barang' => 'B003', 'jumlah' => 3, 'harga_satuan' => 5000, 'harga_beli' => 3800]);

        $trx8 = Transaksi::create([
            'no_transaksi' => 'TRX-20261205-0008',
            'kunci_idempoten' => null,
            'shift_id' => $shiftRina->id,
            'waktu' => '2026-12-05 10:15:08',
            'subtotal' => 119000,
            'diskon' => 5950,
            'total' => 113050,
            'metode_bayar' => 'tunai',
            'nominal_bayar' => 120000,
            'kembalian' => 6950,
            'status' => 'diduga_duplikat',
        ]);
        DetailTransaksi::create(['transaksi_id' => $trx8->id, 'kode_barang' => 'B001', 'jumlah' => 1, 'harga_satuan' => 68000, 'harga_beli' => 62000]);
        DetailTransaksi::create(['transaksi_id' => $trx8->id, 'kode_barang' => 'B002', 'jumlah' => 2, 'harga_satuan' => 18000, 'harga_beli' => 16000]);
        DetailTransaksi::create(['transaksi_id' => $trx8->id, 'kode_barang' => 'B003', 'jumlah' => 3, 'harga_satuan' => 5000, 'harga_beli' => 3800]);

        Retur::create([
            'no_retur' => 'RET-20261205-01',
            'transaksi_id' => $trx7->id,
            'kode_barang' => 'B003',
            'jumlah' => 1,
            'alasan' => 'Rusak/bocor pada tutup botol',
            'tindakan' => 'kembali_uang',
            'layak_jual' => false,
            'status' => 'menunggu',
            'dibuat_oleh' => $kasir->id,
        ]);

        JejakPerubahan::create([
            'waktu' => '2026-12-05 09:40:12',
            'pengguna_id' => $pemilik->id,
            'tabel' => 'barang',
            'aksi' => 'Ubah Harga',
            'nilai_lama' => 'B001: Rp67.000',
            'nilai_baru' => 'B001: Rp68.000',
            'alasan' => 'Penyesuaian harga pemasok',
        ]);

        JejakPerubahan::create([
            'waktu' => '2026-12-05 10:15:09',
            'pengguna_id' => null,
            'tabel' => 'transaksi',
            'aksi' => 'Tandai Duplikat',
            'nilai_lama' => 'lunas',
            'nilai_baru' => 'diduga_duplikat',
            'alasan' => 'Nominal sama dalam 58 detik (TRX-20261205-0008)',
        ]);
    }
}
