<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPenerimaan;
use App\Models\JejakPerubahan;
use App\Models\Pemasok;
use App\Models\Penerimaan;
use App\Models\PesananPemasok;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function index()
    {
        $penerimaans = Penerimaan::with(['pemasok', 'details.barang', 'pembuat', 'verifikator'])
            ->latest()
            ->get();
        $pemasoks = Pemasok::orderBy('nama')->get();
        $barangs = Barang::where('aktif', true)->orderBy('kode')->get();
        $pesananDikirim = PesananPemasok::with(['pemasok', 'barang'])
            ->where('status', 'dikirim')
            ->latest()
            ->get();

        $nextNo = 'INV-' . now()->format('Ymd') . '-' . str_pad((string) (Penerimaan::whereDate('created_at', today())->count() + 1), 2, '0', STR_PAD_LEFT);

        return view('penerimaan.index', compact('penerimaans', 'pemasoks', 'barangs', 'pesananDikirim', 'nextNo'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'no_faktur' => 'required|string|max:50|unique:penerimaan,no_faktur',
            'pemasok_id' => 'required|exists:pemasok,id',
            'tanggal' => 'required|date',
            'status_bayar' => 'required|in:tunai,belum_lunas,lunas',
            'jatuh_tempo' => 'nullable|date',
            'kode_barang' => 'required|exists:barang,kode',
            'jumlah_faktur' => 'required|integer|min:1',
            'jumlah_baik' => 'required|integer|min:0',
            'jumlah_rusak' => 'required|integer|min:0',
            'catatan' => 'nullable|string|max:255',
        ]);

        if ((int) $data['jumlah_baik'] + (int) $data['jumlah_rusak'] !== (int) $data['jumlah_faktur']) {
            return back()->withErrors([
                'jumlah_faktur' => 'Jumlah baik + jumlah rusak harus sama dengan jumlah faktur.',
            ])->withInput();
        }

        DB::transaction(function () use ($data, $request) {
            $penerimaan = Penerimaan::create([
                'no_faktur' => $data['no_faktur'],
                'pemasok_id' => $data['pemasok_id'],
                'tanggal' => $data['tanggal'],
                'status_verifikasi' => 'menunggu',
                'status_bayar' => $data['status_bayar'],
                'jatuh_tempo' => $data['status_bayar'] === 'belum_lunas'
                    ? ($data['jatuh_tempo'] ?? Carbon::parse($data['tanggal'])->addDays(14)->toDateString())
                    : null,
                'dibuat_oleh' => auth()->id(),
            ]);

            DetailPenerimaan::create([
                'penerimaan_id' => $penerimaan->id,
                'kode_barang' => $data['kode_barang'],
                'jumlah_faktur' => $data['jumlah_faktur'],
                'jumlah_baik' => $data['jumlah_baik'],
                'jumlah_rusak' => $data['jumlah_rusak'],
                'catatan' => $data['catatan'],
            ]);

            if ($request->filled('pesanan_id')) {
                PesananPemasok::where('id', $request->pesanan_id)->update(['status' => 'selesai']);
            }
        });

        return redirect()->route('penerimaan.index')->with('success', "Faktur {$data['no_faktur']} diajukan untuk verifikasi Pemilik.");
    }

    public function setujui(Penerimaan $penerimaan)
    {
        if ($penerimaan->status_verifikasi !== 'menunggu') {
            return back()->withErrors(['faktur' => 'Faktur ini sudah diverifikasi sebelumnya.']);
        }

        DB::transaction(function () use ($penerimaan) {
            foreach ($penerimaan->details as $detail) {
                $barang = Barang::where('kode', $detail->kode_barang)->lockForUpdate()->first();
                $stokLama = $barang->stok;
                $barang->stok += $detail->jumlah_baik;
                $barang->save();

                JejakPerubahan::catat(
                    auth()->id(),
                    'penerimaan',
                    'Verifikasi Penerimaan Disetujui',
                    "{$barang->kode}: stok {$stokLama}",
                    "{$barang->kode}: stok {$barang->stok} (+{$detail->jumlah_baik} baik, {$detail->jumlah_rusak} rusak rugi)",
                    "Faktur {$penerimaan->no_faktur} disetujui Pemilik"
                );
            }

            $penerimaan->update([
                'status_verifikasi' => 'disetujui',
                'diverifikasi_oleh' => auth()->id(),
            ]);
        });

        return back()->with('success', "Faktur {$penerimaan->no_faktur} disetujui dan stok bertambah sesuai jumlah baik.");
    }

    public function tolak(Request $request, Penerimaan $penerimaan)
    {
        if ($penerimaan->status_verifikasi !== 'menunggu') {
            return back()->withErrors(['faktur' => 'Faktur ini sudah diverifikasi sebelumnya.']);
        }

        $penerimaan->update([
            'status_verifikasi' => 'ditolak',
            'diverifikasi_oleh' => auth()->id(),
        ]);

        JejakPerubahan::catat(
            auth()->id(),
            'penerimaan',
            'Verifikasi Penerimaan Ditolak',
            'menunggu',
            'ditolak',
            $request->input('alasan', "Faktur {$penerimaan->no_faktur} ditolak Pemilik")
        );

        return back()->with('success', "Faktur {$penerimaan->no_faktur} ditolak.");
    }

    public function lunasi(Penerimaan $penerimaan)
    {
        if ($penerimaan->status_bayar === 'lunas') {
            return back()->withErrors(['faktur' => 'Faktur ini sudah berstatus lunas.']);
        }

        $lama = $penerimaan->status_bayar;
        $penerimaan->update(['status_bayar' => 'lunas']);

        JejakPerubahan::catat(
            auth()->id(),
            'penerimaan',
            'Pelunasan Utang Pemasok',
            "{$penerimaan->no_faktur}: {$lama}",
            "{$penerimaan->no_faktur}: lunas",
            "Pembayaran faktur {$penerimaan->no_faktur} dilunasi oleh Pemilik"
        );

        return back()->with('success', "Faktur {$penerimaan->no_faktur} ditandai Lunas dan dicatat di Jejak Perubahan.");
    }
}