<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\JejakPerubahan;
use App\Models\Shift;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PosController extends Controller
{
    public function index()
    {
        $shiftAktif = Shift::where('kasir_id', auth()->id())->where('terkunci', false)->latest()->first();

        if (!$shiftAktif) {
            return redirect()->route('shift.index')->with('warning', 'Silakan buka shift terlebih dahulu sebelum menggunakan Layar Kasir (POS).');
        }

        $barangs = Barang::where('aktif', true)->orderBy('kode')->get();
        $kategoris = $barangs->groupBy('kategori')->map->count();
        $menipisCount = $barangs->filter->isMenipis()->count();

        $nextTrx = $this->generateNoTransaksi();
        $idempotencyKey = (string) Str::uuid();

        return view('pos.index', compact('shiftAktif', 'barangs', 'kategoris', 'menipisCount', 'nextTrx', 'idempotencyKey'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kunci_idempoten' => 'required|string|max:80',
            'metode_bayar' => 'required|in:tunai,qris,transfer',
            'nominal_bayar' => 'required|integer|min:0',
            'diskon_manual' => 'nullable|integer|min:0',
            'items' => 'required|array|min:1',
            'items.*.kode' => 'required|exists:barang,kode',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        // Cek idempotensi agar tidak terjadi dobel kirim saat jaringan terputus
        $existing = Transaksi::where('kunci_idempoten', $data['kunci_idempoten'])->first();
        if ($existing) {
            return redirect()->route('transaksi.struk', $existing);
        }

        $shiftAktif = Shift::where('kasir_id', auth()->id())->where('terkunci', false)->latest()->first();
        if (!$shiftAktif) {
            return back()->withErrors(['pos' => 'Tidak ada shift aktif. Buka shift terlebih dahulu.']);
        }

        try {
            $transaksi = DB::transaction(function () use ($data, $shiftAktif) {
                $subtotal = 0;
                $itemsResolved = [];

                foreach ($data['items'] as $item) {
                    $barang = Barang::where('kode', $item['kode'])->lockForUpdate()->firstOrFail();
                    if ($barang->stok < $item['qty']) {
                        throw new \RuntimeException("Stok {$barang->nama} tidak mencukupi (tersedia: {$barang->stok}).");
                    }
                    $subtotal += $barang->harga_jual * $item['qty'];
                    $itemsResolved[] = ['barang' => $barang, 'qty' => $item['qty']];
                }

                // Aturan Bisnis 3: Diskon otomatis 5% untuk total belanja > Rp100.000; diskon lain hanya Pemilik
                $diskon = $subtotal > 100000 ? (int) round($subtotal * 0.05) : 0;
                if (!empty($data['diskon_manual']) && auth()->user()->peran === 'pemilik') {
                    $diskon = min($subtotal, (int) $data['diskon_manual']);
                }

                $total = max(0, $subtotal - $diskon);
                $nominalBayar = $data['metode_bayar'] === 'tunai' ? (int) $data['nominal_bayar'] : $total;

                if ($data['metode_bayar'] === 'tunai' && $nominalBayar < $total) {
                    throw new \RuntimeException('Pembayaran tunai kurang dari total belanja.');
                }

                $kembalian = $data['metode_bayar'] === 'tunai' ? ($nominalBayar - $total) : 0;

                // Deteksi potensi duplikat (nominal sama dalam 2 menit oleh shift sama)
                $duplikat = Transaksi::where('shift_id', $shiftAktif->id)
                    ->where('total', $total)
                    ->where('waktu', '>=', now()->subMinutes(2))
                    ->exists();

                $transaksi = Transaksi::create([
                    'no_transaksi' => $this->generateNoTransaksi(),
                    'kunci_idempoten' => $data['kunci_idempoten'],
                    'shift_id' => $shiftAktif->id,
                    'waktu' => now(),
                    'subtotal' => $subtotal,
                    'diskon' => $diskon,
                    'total' => $total,
                    'metode_bayar' => $data['metode_bayar'],
                    'nominal_bayar' => $nominalBayar,
                    'kembalian' => $kembalian,
                    'status' => $duplikat ? 'diduga_duplikat' : 'lunas',
                ]);

                foreach ($itemsResolved as $row) {
                    $b = $row['barang'];
                    $b->stok -= $row['qty'];
                    $b->save();

                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'kode_barang' => $b->kode,
                        'jumlah' => $row['qty'],
                        'harga_satuan' => $b->harga_jual,
                        'harga_beli' => $b->harga_beli,
                    ]);
                }

                if ($duplikat) {
                    JejakPerubahan::catat(
                        null,
                        'transaksi',
                        'Tandai Duplikat',
                        'lunas',
                        'diduga_duplikat',
                        "Nominal sama dalam waktu berdekatan ({$transaksi->no_transaksi})"
                    );
                }

                return $transaksi;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['pos' => $e->getMessage()]);
        }

        return redirect()->route('transaksi.struk', $transaksi)->with('success', "Transaksi {$transaksi->no_transaksi} berhasil disimpan.");
    }

    public function struk(Transaksi $transaksi)
    {
        $transaksi->load(['details.barang', 'shift.kasir']);
        return view('pos.struk', compact('transaksi'));
    }

    private function generateNoTransaksi(): string
    {
        $prefix = 'TRX-' . now()->format('Ymd') . '-';
        $last = Transaksi::where('no_transaksi', 'like', $prefix . '%')
            ->orderByDesc('no_transaksi')
            ->first();
        $num = $last ? ((int) substr($last->no_transaksi, -4) + 1) : 1;

        return $prefix . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    }
}
