<?php

namespace App\Http\Controllers;

use App\Models\JejakPerubahan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['shift.kasir', 'details.barang'])->latest('waktu')->get();
        $duplikatCount = $transaksis->where('status', 'diduga_duplikat')->count();
        $auditLogs = JejakPerubahan::with('pengguna')->latest('waktu')->limit(20)->get();

        return view('transaksi.index', compact('transaksis', 'duplikatCount', 'auditLogs'));
    }

    public function tandaiDuplikat(Request $request, Transaksi $transaksi)
    {
        $data = $request->validate([
            'alasan' => 'required|string|max:255',
        ]);

        $lama = $transaksi->status;
        $baru = $lama === 'diduga_duplikat' ? 'lunas' : 'diduga_duplikat';
        $transaksi->update(['status' => $baru]);

        JejakPerubahan::catat(
            auth()->id(),
            'transaksi',
            $baru === 'diduga_duplikat' ? 'Tandai Duplikat' : 'Pulihkan Status Lunas',
            $lama,
            $baru,
            $data['alasan'] . " ({$transaksi->no_transaksi})"
        );

        return back()->with('success', "Status {$transaksi->no_transaksi} diperbarui dan dicatat di Jejak Perubahan.");
    }

    public function catatAlasan(Request $request, Transaksi $transaksi)
    {
        $data = $request->validate([
            'alasan' => 'required|string|max:255',
        ]);

        JejakPerubahan::catat(
            auth()->id(),
            'transaksi',
            'Catatan Transaksi',
            $transaksi->no_transaksi,
            $transaksi->status,
            $data['alasan']
        );

        return back()->with('success', "Catatan untuk {$transaksi->no_transaksi} tersimpan di Audit Log.");
    }
}
