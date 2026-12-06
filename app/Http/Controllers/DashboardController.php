<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Penerimaan;
use App\Models\Retur;
use App\Models\Shift;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->peran === 'pemasok') {
            return redirect()->route('portal.pemasok');
        }
        
        if ($user->peran === 'pemilik') {
            $today = now()->toDateString();
            $transaksiQuery = Transaksi::where('status', 'lunas');
            $penjualanHariIni = (clone $transaksiQuery)->sum('total');
            $totalTransaksi = Transaksi::count();
            $duplikatCount = Transaksi::where('status', 'diduga_duplikat')->count();

            $labaKotor = DetailTransaksi::whereHas('transaksi', fn ($q) => $q->where('status', 'lunas'))
                ->selectRaw('COALESCE(SUM((harga_satuan - harga_beli) * jumlah), 0) as laba')
                ->value('laba') ?? 0;

            $margin = $penjualanHariIni > 0 ? round(($labaKotor / $penjualanHariIni) * 100, 1) : 0;

            $tunaiPct = $penjualanHariIni > 0
                ? round(((clone $transaksiQuery)->where('metode_bayar', 'tunai')->sum('total') / $penjualanHariIni) * 100)
                : 0;
            $qrisPct = $penjualanHariIni > 0
                ? round(((clone $transaksiQuery)->where('metode_bayar', 'qris')->sum('total') / $penjualanHariIni) * 100)
                : 0;

            $penerimaanPending = Penerimaan::with(['pemasok', 'details.barang'])
                ->where('status_verifikasi', 'menunggu')
                ->latest()
                ->get();

            $returPending = Retur::with(['barang', 'transaksi'])
                ->where('status', 'menunggu')
                ->latest()
                ->get();

            $shiftSelisih = Shift::with('kasir')
                ->where('terkunci', true)
                ->where(fn ($q) => $q->where('selisih', '!=', 0)->orWhereNotNull('catatan_klarifikasi'))
                ->latest()
                ->get();

            $perluTinjauanCount = $penerimaanPending->count() + $returPending->count() + $duplikatCount + $shiftSelisih->count();

            $barangs = Barang::where('aktif', true)->orderByRaw('stok < stok_minimum DESC')->orderBy('kode')->get();
            $menipisCount = $barangs->filter->isMenipis()->count();

            $barangTerlaris = DetailTransaksi::select('kode_barang', DB::raw('SUM(jumlah) as total_qty'), DB::raw('SUM(jumlah * harga_satuan) as total_omzet'))
                ->whereHas('transaksi', fn ($q) => $q->where('status', 'lunas'))
                ->groupBy('kode_barang')
                ->orderByDesc('total_qty')
                ->with('barang')
                ->limit(5)
                ->get();

            return view('dashboard.pemilik', compact(
                'penjualanHariIni', 'totalTransaksi', 'duplikatCount', 'labaKotor', 'margin',
                'tunaiPct', 'qrisPct', 'penerimaanPending', 'returPending', 'shiftSelisih',
                'perluTinjauanCount', 'barangs', 'menipisCount', 'barangTerlaris'
            ));
        }

        if ($user->peran === 'admin_gudang') {
            $totalJenisBarang = Barang::where('aktif', true)->count();
            $stokMenipis = Barang::where('aktif', true)->whereColumn('stok', '<', 'stok_minimum')->orderBy('kode')->get();
            $stokAman = Barang::where('aktif', true)->whereColumn('stok', '>=', 'stok_minimum')->orderBy('kode')->limit(3)->get();
            $penerimaanPendingCount = Penerimaan::where('status_verifikasi', 'menunggu')->count();
            $penerimaanTerbaru = Penerimaan::with(['pemasok', 'details.barang'])->latest()->limit(5)->get();

            return view('dashboard.gudang', compact(
                'totalJenisBarang', 'stokMenipis', 'stokAman', 'penerimaanPendingCount', 'penerimaanTerbaru'
            ));
        }

        // Kasir
        $shiftAktif = Shift::where('kasir_id', $user->id)->where('terkunci', false)->latest()->first();
        $shiftReferensi = $shiftAktif ?? Shift::where('kasir_id', $user->id)->latest()->first();

        $transaksiShift = $shiftReferensi
            ? Transaksi::where('shift_id', $shiftReferensi->id)->latest('waktu')->limit(5)->get()
            : collect();

        $penjualanShift = $shiftReferensi
            ? Transaksi::where('shift_id', $shiftReferensi->id)->where('status', 'lunas')->sum('total')
            : 0;
        $jumlahTransaksiShift = $shiftReferensi
            ? Transaksi::where('shift_id', $shiftReferensi->id)->count()
            : 0;
        $duplikatShiftCount = $shiftReferensi
            ? Transaksi::where('shift_id', $shiftReferensi->id)->where('status', 'diduga_duplikat')->count()
            : 0;

        $penjualanTunaiShift = $shiftReferensi
            ? Transaksi::where('shift_id', $shiftReferensi->id)->where('status', 'lunas')->where('metode_bayar', 'tunai')->sum('total')
            : 0;
        $kasLaci = ($shiftReferensi->modal_awal ?? 0) + $penjualanTunaiShift;
        $kasKecil = $shiftReferensi->kas_kecil ?? 0;

        return view('dashboard.kasir', compact(
            'shiftAktif', 'shiftReferensi', 'transaksiShift', 'penjualanShift',
            'jumlahTransaksiShift', 'duplikatShiftCount', 'kasLaci', 'kasKecil'
        ));
    }
}
