<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\JejakPerubahan;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::orderByRaw('aktif DESC, (stok < stok_minimum) DESC, kode ASC')->get();
        $aktifCount = $barangs->where('aktif', true)->count();
        $menipisCount = $barangs->where('aktif', true)->filter->isMenipis()->count();

        // Generate next code suggestion
        $last = Barang::orderByDesc('kode')->first();
        $nextNum = $last ? ((int) preg_replace('/\D/', '', $last->kode) + 1) : 1;
        $nextKode = 'B' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);

        return view('barang.index', compact('barangs', 'aktifCount', 'menipisCount', 'nextKode'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:20|unique:barang,kode',
            'nama' => 'required|string|max:120',
            'kategori' => 'required|string|max:60',
            'satuan' => 'nullable|string|max:30',
            'harga_beli' => 'required|integer|min:0',
            'harga_jual' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ], [
            'kode.unique' => 'Kode barcode sudah digunakan.',
            'kode.required' => 'Kode barang wajib diisi.',
            'nama.required' => 'Nama barang wajib diisi.',
            'harga_beli.min' => 'Harga beli tidak boleh kurang dari 0.',
            'harga_jual.min' => 'Harga jual tidak boleh kurang dari 0.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'stok_minimum.min' => 'Stok minimum tidak boleh kurang dari 0.',
        ]);

        if ($data['harga_jual'] < $data['harga_beli'] && auth()->user()->peran !== 'pemilik') {
            return back()->withErrors([
                'harga_jual' => 'Harga jual tidak boleh lebih rendah dari harga beli kecuali disetujui Pemilik.',
            ])->withInput();
        }

        $data['satuan'] = $data['satuan'] ?? 'pcs';
        $data['aktif'] = true;

        $barang = Barang::create($data);

        JejakPerubahan::catat(
            auth()->id(),
            'barang',
            'Tambah Barang',
            null,
            "{$barang->kode} - {$barang->nama} (Jual Rp" . number_format($barang->harga_jual, 0, ',', '.') . ")",
            'Pendaftaran barang baru'
        );

        return redirect()->route('barang.index')->with('success', "Barang {$barang->kode} berhasil ditambahkan.");
    }

    public function update(Request $request, string $kode)
    {
        $barang = Barang::findOrFail($kode);

        $data = $request->validate([
            'nama' => 'required|string|max:120',
            'kategori' => 'required|string|max:60',
            'satuan' => 'nullable|string|max:30',
            'harga_beli' => 'required|integer|min:0',
            'harga_jual' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'alasan' => 'nullable|string|max:255',
        ], [
            'nama.required' => 'Nama barang wajib diisi.',
            'harga_beli.min' => 'Harga beli tidak boleh kurang dari 0.',
            'harga_jual.min' => 'Harga jual tidak boleh kurang dari 0.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'stok_minimum.min' => 'Stok minimum tidak boleh kurang dari 0.',
        ]);

        if ($data['harga_jual'] < $data['harga_beli'] && auth()->user()->peran !== 'pemilik') {
            return back()->withErrors([
                'harga_jual' => 'Harga jual tidak boleh lebih rendah dari harga beli kecuali disetujui Pemilik.',
            ])->withInput();
        }

        $oldHarga = $barang->harga_jual;
        $barang->update([
            'nama' => $data['nama'],
            'kategori' => $data['kategori'],
            'satuan' => $data['satuan'] ?? $barang->satuan,
            'harga_beli' => $data['harga_beli'],
            'harga_jual' => $data['harga_jual'],
            'stok' => $data['stok'],
            'stok_minimum' => $data['stok_minimum'],
        ]);

        if ($oldHarga !== (int) $data['harga_jual']) {
            JejakPerubahan::catat(
                auth()->id(),
                'barang',
                'Ubah Harga',
                "{$barang->kode}: Rp" . number_format($oldHarga, 0, ',', '.'),
                "{$barang->kode}: Rp" . number_format($data['harga_jual'], 0, ',', '.'),
                $data['alasan'] ?? 'Pembaruan harga barang'
            );
        }

        return redirect()->route('barang.index')->with('success', "Barang {$barang->kode} berhasil diperbarui.");
    }

    public function toggleAktif(string $kode)
    {
        $barang = Barang::findOrFail($kode);
        $old = $barang->aktif ? 'Aktif' : 'Nonaktif';
        $barang->aktif = !$barang->aktif;
        $barang->save();
        $new = $barang->aktif ? 'Aktif' : 'Nonaktif';

        JejakPerubahan::catat(
            auth()->id(),
            'barang',
            $barang->aktif ? 'Aktifkan Barang' : 'Nonaktifkan Barang',
            "{$barang->kode}: {$old}",
            "{$barang->kode}: {$new}",
            'Perubahan status aktif barang (tidak dihapus)'
        );

        return redirect()->route('barang.index')->with('success', "Status {$barang->kode} diubah menjadi {$new}.");
    }
}
