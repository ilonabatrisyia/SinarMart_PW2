<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPenerimaan;
use App\Models\DetailTransaksi;
use App\Models\Retur;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'harian');
        $tanggal = $request->get('tanggal', now()->toDateString());
        $ref = Carbon::parse($tanggal);

        if ($periode === 'mingguan') {
            $start = $ref->copy()->startOfWeek();
            $end = $ref->copy()->endOfWeek();
            $labelPeriode = 'Mingguan (' . $start->format('d M') . ' – ' . $end->format('d M Y') . ')';
        } elseif ($periode === 'bulanan') {
            $start = $ref->copy()->startOfMonth();
            $end = $ref->copy()->endOfMonth();
            $labelPeriode = 'Bulanan (' . $ref->translatedFormat('F Y') . ')';
        } else {
            $periode = 'harian';
            $start = $ref->copy()->startOfDay();
            $end = $ref->copy()->endOfDay();
            $labelPeriode = 'Harian (' . $ref->translatedFormat('d F Y') . ')';
        }

        $trxLunas = Transaksi::with('shift.kasir')
            ->where('status', 'lunas')
            ->whereBetween('waktu', [$start, $end])
            ->latest('waktu')
            ->get();

        $totalPenjualan = $trxLunas->sum('total');
        $jumlahTransaksi = $trxLunas->count();
        $totalTunai = $trxLunas->where('metode_bayar', 'tunai')->sum('total');
        $totalQris = $trxLunas->where('metode_bayar', 'qris')->sum('total');
        $totalTransfer = $trxLunas->where('metode_bayar', 'transfer')->sum('total');

        $labaKotor = DetailTransaksi::whereHas('transaksi', function ($q) use ($start, $end) {
            $q->where('status', 'lunas')->whereBetween('waktu', [$start, $end]);
        })->selectRaw('COALESCE(SUM((harga_satuan - harga_beli) * jumlah), 0) as laba')->value('laba') ?? 0;

        $margin = $totalPenjualan > 0 ? round(($labaKotor / $totalPenjualan) * 100, 1) : 0;

        $kerugianPenerimaan = DetailPenerimaan::join('penerimaan', 'detail_penerimaan.penerimaan_id', '=', 'penerimaan.id')
            ->join('barang', 'detail_penerimaan.kode_barang', '=', 'barang.kode')
            ->where('penerimaan.status_verifikasi', 'disetujui')
            ->whereBetween('penerimaan.tanggal', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('COALESCE(SUM(detail_penerimaan.jumlah_rusak * barang.harga_beli), 0) as rugi')
            ->value('rugi') ?? 0;

        $kerugianRetur = Retur::join('barang', 'retur.kode_barang', '=', 'barang.kode')
            ->where('retur.status', 'disetujui')
            ->where('retur.layak_jual', false)
            ->whereBetween('retur.created_at', [$start, $end])
            ->selectRaw('COALESCE(SUM(retur.jumlah * barang.harga_beli), 0) as rugi')
            ->value('rugi') ?? 0;

        $totalKerugian = $kerugianPenerimaan + $kerugianRetur;

        $barangTerlaris = DetailTransaksi::select('kode_barang', DB::raw('SUM(jumlah) as total_qty'), DB::raw('SUM(jumlah * harga_satuan) as total_omzet'))
            ->whereHas('transaksi', function ($q) use ($start, $end) {
                $q->where('status', 'lunas')->whereBetween('waktu', [$start, $end]);
            })
            ->groupBy('kode_barang')
            ->orderByDesc('total_qty')
            ->with('barang')
            ->limit(10)
            ->get();

        $stokMenipis = Barang::where('aktif', true)->whereColumn('stok', '<', 'stok_minimum')->orderBy('kode')->get();

        return view('laporan.index', compact(
            'periode', 'tanggal', 'labelPeriode', 'trxLunas',
            'totalPenjualan', 'jumlahTransaksi', 'totalTunai', 'totalQris', 'totalTransfer',
            'labaKotor', 'margin', 'totalKerugian', 'barangTerlaris', 'stokMenipis'
        ));
    }
}