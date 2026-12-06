<?php

namespace App\Http\Controllers;

use App\Models\JejakPerubahan;
use App\Models\Shift;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $shiftAktif = Shift::where('kasir_id', $user->id)->where('terkunci', false)->latest()->first();

        $ringkasanAktif = null;
        if ($shiftAktif) {
            $trx = Transaksi::where('shift_id', $shiftAktif->id)->where('status', 'lunas')->get();
            $tunai = $trx->where('metode_bayar', 'tunai')->sum('total');
            $qris = $trx->where('metode_bayar', 'qris')->sum('total');
            $transfer = $trx->where('metode_bayar', 'transfer')->sum('total');
            $ringkasanAktif = [
                'jumlah_trx' => $trx->count(),
                'tunai' => $tunai,
                'qris' => $qris,
                'transfer' => $transfer,
                'uang_seharusnya' => $shiftAktif->modal_awal + $tunai - $shiftAktif->kas_kecil,
            ];
        }

        $shifts = Shift::with('kasir')
            ->when($user->peran === 'kasir', fn ($q) => $q->where('kasir_id', $user->id))
            ->latest('waktu_buka')
            ->get();

        return view('shift.index', compact('shiftAktif', 'ringkasanAktif', 'shifts'));
    }

    public function buka(Request $request)
    {
        // Aturan Bisnis 9: Satu kasir hanya boleh memiliki satu shift terbuka pada satu waktu
        $sudahBuka = Shift::where('kasir_id', auth()->id())->where('terkunci', false)->exists();
        if ($sudahBuka) {
            return back()->withErrors(['shift' => 'Anda masih memiliki shift yang terbuka. Tutup shift terlebih dahulu.']);
        }

        $data = $request->validate([
            'modal_awal' => 'required|integer|min:0',
        ]);

        Shift::create([
            'kasir_id' => auth()->id(),
            'waktu_buka' => now(),
            'modal_awal' => $data['modal_awal'],
            'terkunci' => false,
        ]);

        return redirect()->route('pos.index')->with('success', 'Shift berhasil dibuka. Selamat bertugas!');
    }

    public function tutup(Request $request, Shift $shift)
    {
        if ($shift->terkunci) {
            return back()->withErrors(['shift' => 'Shift sudah terkunci dan tidak dapat diubah.']);
        }

        if ($shift->kasir_id !== auth()->id() && auth()->user()->peran !== 'pemilik') {
            abort(403);
        }

        $data = $request->validate([
            'uang_fisik' => 'required|integer|min:0',
            'kas_kecil' => 'nullable|integer|min:0',
            'catatan_kas_kecil' => 'nullable|string|max:255',
        ]);

        $tunai = Transaksi::where('shift_id', $shift->id)
            ->where('status', 'lunas')
            ->where('metode_bayar', 'tunai')
            ->sum('total');

        $kasKecil = (int) ($data['kas_kecil'] ?? 0);
        $uangSeharusnya = $shift->modal_awal + $tunai - $kasKecil;
        $selisih = (int) $data['uang_fisik'] - $uangSeharusnya;

        $shift->update([
            'waktu_tutup' => now(),
            'uang_fisik' => $data['uang_fisik'],
            'kas_kecil' => $kasKecil,
            'catatan_kas_kecil' => $data['catatan_kas_kecil'] ?? null,
            'selisih' => $selisih,
            'terkunci' => true,
        ]);

        return redirect()->route('shift.index')->with('success', 'Shift berhasil ditutup dan dikunci.');
    }

    public function klarifikasi(Request $request, Shift $shift)
    {
        $data = $request->validate([
            'catatan_klarifikasi' => 'required|string|max:500',
        ]);

        $lama = $shift->catatan_klarifikasi;
        $shift->update(['catatan_klarifikasi' => $data['catatan_klarifikasi']]);

        JejakPerubahan::catat(
            auth()->id(),
            'shift',
            'Klarifikasi Shift',
            $lama,
            $data['catatan_klarifikasi'],
            "Klarifikasi shift #{$shift->id}"
        );

        return back()->with('success', 'Catatan klarifikasi shift berhasil disimpan.');
    }
}
