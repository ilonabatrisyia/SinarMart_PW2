<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pemasok;
use App\Models\Penerimaan;
use App\Models\PesananPemasok;
use Illuminate\Http\Request;

class PemasokController extends Controller
{
    public function index()
    {
        $pemasoks = Pemasok::orderBy('nama')->get();
        $pembayarans = Penerimaan::with(['pemasok', 'details.barang'])
            ->latest('tanggal')
            ->get();
        $barangs = Barang::where('aktif', true)
            ->orderByRaw('stok < stok_minimum DESC')
            ->orderBy('kode')
            ->get();
        $pesanans = PesananPemasok::with(['pemasok', 'barang', 'pembuat'])
            ->latest()
            ->get();

        return view('pemasok.index', compact('pemasoks', 'pembayarans', 'barangs', 'pesanans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:120',
            'kontak' => 'nullable|string|max:100',
        ]);

        Pemasok::create($data);
        return back()->with('success', 'Pemasok berhasil ditambahkan.');
    }

    public function update(Request $request, Pemasok $pemasok)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:120',
            'kontak' => 'nullable|string|max:100',
        ]);

        $pemasok->update($data);
        return back()->with('success', 'Data pemasok berhasil diperbarui.');
    }

    public function pesan(Request $request)
    {
        $data = $request->validate([
            'pemasok_id' => 'required|exists:pemasok,id',
            'kode_barang' => 'required|exists:barang,kode',
            'jumlah_pesan' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:255',
        ]);

        $no = 'PO-' . now()->format('Ymd') . '-' . str_pad(
            (string) (PesananPemasok::whereDate('created_at', today())->count() + 1),
            2,
            '0',
            STR_PAD_LEFT
        );

        PesananPemasok::create([
            'no_pesanan' => $no,
            'pemasok_id' => $data['pemasok_id'],
            'kode_barang' => $data['kode_barang'],
            'jumlah_pesan' => $data['jumlah_pesan'],
            'catatan' => $data['catatan'],
            'status' => 'dipesan',
            'dibuat_oleh' => auth()->id(),
        ]);

        return back()->with('success', "Pesanan {$no} berhasil dikirim ke pemasok.");
    }
}