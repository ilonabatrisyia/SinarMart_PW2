<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\JejakPerubahan;
use App\Models\Penerimaan;
use App\Models\PesananPemasok;

class PortalPemasokController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $pemasokId = $user->pemasok_id;

        $pesananRestok = Barang::where('aktif', true)
            ->whereColumn('stok', '<', 'stok_minimum')
            ->orderBy('kode')
            ->get();

        $pesanans = PesananPemasok::with('barang')
            ->where('pemasok_id', $pemasokId)
            ->latest()
            ->get();

        $penerimaans = Penerimaan::with(['details.barang'])
            ->where('pemasok_id', $pemasokId)
            ->latest()
            ->get();

        $totalBelumLunas = $penerimaans->where('status_bayar', 'belum_lunas')->count();
        $totalBarangRusak = $penerimaans->flatMap->details->sum('jumlah_rusak');

        return view('portal_pemasok.index', compact(
            'user', 'pesananRestok', 'pesanans', 'penerimaans', 'totalBelumLunas', 'totalBarangRusak'
        ));
    }

    public function konfirmasiPengiriman(Penerimaan $penerimaan)
    {
        if ($penerimaan->pemasok_id !== auth()->user()->pemasok_id) {
            abort(403, 'Anda tidak dapat mengonfirmasi pengiriman milik pemasok lain.');
        }

        $penerimaan->update([
            'konfirmasi_pemasok' => true,
            'waktu_konfirmasi_pemasok' => now(),
        ]);

        JejakPerubahan::catat(
            auth()->id(),
            'penerimaan',
            'Konfirmasi Pengiriman Pemasok',
            'belum dikonfirmasi',
            'dikonfirmasi',
            "Pemasok mengonfirmasi pengiriman faktur {$penerimaan->no_faktur}"
        );

        return back()->with('success', "Pengiriman untuk faktur {$penerimaan->no_faktur} berhasil dikonfirmasi.");
    }

    public function konfirmasiPesanan(PesananPemasok $pesanan)
    {
        if ($pesanan->pemasok_id !== auth()->user()->pemasok_id) {
            abort(403, 'Akses ditolak.');
        }

        $pesanan->update([
            'status' => 'dikirim',
            'waktu_konfirmasi' => now(),
        ]);

        return back()->with('success', "Pesanan {$pesanan->no_pesanan} dikonfirmasi sedang dikirim.");
    }
}