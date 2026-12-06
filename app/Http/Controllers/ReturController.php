<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\JejakPerubahan;
use App\Models\Retur;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturController extends Controller
{
    public function index()
    {
        $returs = Retur::with(['transaksi', 'barang', 'pembuat', 'penyetuju'])->latest()->get();
        $transaksis = Transaksi::with('details.barang')
            ->where('status', 'lunas')
            ->where('waktu', '>=', now()->subDays(2))
            ->latest('waktu')
            ->get();

        return view('retur.index', compact('returs', 'transaksis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'no_transaksi' => 'required|exists:transaksi,no_transaksi',
            'kode_barang' => 'required|exists:barang,kode',
            'jumlah' => 'required|integer|min:1',
            'alasan' => 'required|string|max:255',
            'tindakan' => 'required|in:kembali_uang,tukar_barang',
            'layak_jual' => 'required|boolean',
        ]);

        $transaksi = Transaksi::with('details')->where('no_transaksi', $data['no_transaksi'])->firstOrFail();

        // Aturan Bisnis 7: Retur maksimal 2 hari setelah pembelian
        if (now()->greaterThan($transaksi->waktu->copy()->addDays(2))) {
            return back()->withErrors(['no_transaksi' => 'Batas waktu retur maksimal 2 hari setelah pembelian sudah terlewati.'])->withInput();
        }

        $detail = $transaksi->details->firstWhere('kode_barang', $data['kode_barang']);
        if (!$detail || $data['jumlah'] > $detail->jumlah) {
            return back()->withErrors(['kode_barang' => 'Barang tidak ada di transaksi tersebut atau jumlah retur melebihi pembelian.'])->withInput();
        }

        $noRetur = 'RET-' . now()->format('Ymd') . '-' . str_pad((string) (Retur::whereDate('created_at', today())->count() + 1), 2, '0', STR_PAD_LEFT);

        Retur::create([
            'no_retur' => $noRetur,
            'transaksi_id' => $transaksi->id,
            'kode_barang' => $data['kode_barang'],
            'jumlah' => $data['jumlah'],
            'alasan' => $data['alasan'],
            'tindakan' => $data['tindakan'],
            'layak_jual' => (bool) $data['layak_jual'],
            'status' => 'menunggu',
            'dibuat_oleh' => auth()->id(),
        ]);

        return back()->with('success', "Pengajuan retur {$noRetur} berhasil dicatat dan menunggu persetujuan Pemilik.");
    }

    public function setujui(Retur $retur)
    {
        if ($retur->status !== 'menunggu') {
            return back()->withErrors(['retur' => 'Retur ini sudah diproses.']);
        }

        DB::transaction(function () use ($retur) {
            if ($retur->layak_jual) {
                $barang = Barang::where('kode', $retur->kode_barang)->lockForUpdate()->first();
                $stokLama = $barang->stok;
                $barang->stok += $retur->jumlah;
                $barang->save();

                JejakPerubahan::catat(
                    auth()->id(),
                    'retur',
                    'Retur Disetujui (Layak Jual)',
                    "{$barang->kode}: stok {$stokLama}",
                    "{$barang->kode}: stok {$barang->stok} (+{$retur->jumlah})",
                    "Retur {$retur->no_retur} disetujui"
                );
            } else {
                JejakPerubahan::catat(
                    auth()->id(),
                    'retur',
                    'Retur Disetujui (Rusak/Kerugian)',
                    'menunggu',
                    'disetujui (stok tidak bertambah)',
                    "Retur {$retur->no_retur} dicatat sebagai kerugian barang rusak"
                );
            }

            $retur->update([
                'status' => 'disetujui',
                'disetujui_oleh' => auth()->id(),
            ]);
        });

        return back()->with('success', "Retur {$retur->no_retur} disetujui.");
    }

    public function tolak(Retur $retur)
    {
        if ($retur->status !== 'menunggu') {
            return back()->withErrors(['retur' => 'Retur ini sudah diproses.']);
        }

        $retur->update([
            'status' => 'ditolak',
            'disetujui_oleh' => auth()->id(),
        ]);

        return back()->with('success', "Retur {$retur->no_retur} ditolak.");
    }
}
