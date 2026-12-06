@extends('layouts.app')
@section('title', 'Laporan Penjualan & Laba')
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-900">Laporan Penjualan & Laba</h1>
        <p class="text-xs text-gray-500 mt-0.5">{{ $labelPeriode }}</p>
    </div>
    <button type="button" onclick="window.print()" class="bg-[#C2410C] hover:bg-[#9A3412] text-white font-medium rounded-lg px-4 py-2 text-xs transition print:hidden">
        Cetak Laporan
    </button>
</div>

<!-- Filter Periode -->
<form method="GET" action="{{ route('laporan.index') }}" class="bg-white border border-gray-200 rounded-xl p-4 mb-6 flex flex-wrap items-center gap-3 text-xs print:hidden">
    <div class="flex gap-1.5">
        @foreach(['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan'] as $key => $label)
            <button type="submit" name="periode" value="{{ $key }}"
                class="px-3.5 py-1.5 rounded-lg font-medium {{ $periode === $key ? 'bg-[#FEF08A] text-gray-900 font-semibold' : 'border border-gray-300 text-gray-700 hover:bg-gray-50' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>
    <div class="flex items-center gap-2 ml-auto">
        <label class="text-gray-600 font-medium">Tanggal acuan:</label>
        <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()"
            class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs">
    </div>
</form>

<!-- 4 KPI Cards -->
<div class="bg-white border border-gray-200 rounded-xl grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-gray-200 mb-6">
    <div class="p-4">
        <div class="text-xs text-gray-500">Total Penjualan</div>
        <div class="text-2xl font-bold text-gray-900 mt-1 tabular-nums">Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</div>
        <div class="text-xs text-gray-500 mt-1">{{ $jumlahTransaksi }} transaksi lunas</div>
    </div>
    <div class="p-4">
        <div class="text-xs text-gray-500">Laba Kotor</div>
        <div class="text-2xl font-bold text-green-700 mt-1 tabular-nums">Rp{{ number_format($labaKotor, 0, ',', '.') }}</div>
        <div class="text-xs text-gray-500 mt-1">Margin {{ $margin }}%</div>
    </div>
    <div class="p-4">
        <div class="text-xs text-gray-500">Rincian Metode Bayar</div>
        <div class="text-xs text-gray-800 mt-1.5 space-y-0.5 tabular-nums">
            <div>Tunai: <strong>Rp{{ number_format($totalTunai, 0, ',', '.') }}</strong></div>
            <div>QRIS: <strong>Rp{{ number_format($totalQris, 0, ',', '.') }}</strong> · Transfer: <strong>Rp{{ number_format($totalTransfer, 0, ',', '.') }}</strong></div>
        </div>
    </div>
    <div class="p-4">
        <div class="text-xs text-gray-500">Kerugian Barang Rusak</div>
        <div class="text-2xl font-bold text-red-600 mt-1 tabular-nums">Rp{{ number_format($totalKerugian, 0, ',', '.') }}</div>
        <div class="text-xs text-gray-500 mt-1">Dari penerimaan &amp; retur rusak</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
    <!-- Barang Terlaris -->
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <h2 class="text-sm font-semibold text-gray-900 mb-3">Barang Terlaris</h2>
        <div class="divide-y divide-gray-100 text-xs">
            @forelse($barangTerlaris as $item)
                <div class="py-2.5 flex justify-between">
                    <span class="font-medium text-gray-800">{{ $item->kode_barang }} — {{ $item->barang->nama ?? '' }}</span>
                    <span class="font-semibold text-gray-900 tabular-nums">{{ $item->total_qty }} unit · Rp{{ number_format($item->total_omzet, 0, ',', '.') }}</span>
                </div>
            @empty
                <p class="py-4 text-gray-500">Belum ada penjualan pada periode ini.</p>
            @endforelse
        </div>
    </div>

    <!-- Stok Menipis -->
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <h2 class="text-sm font-semibold text-gray-900 mb-3">Peringatan Stok Menipis ({{ $stokMenipis->count() }})</h2>
        <div class="divide-y divide-gray-100 text-xs">
            @forelse($stokMenipis as $b)
                <div class="py-2.5 flex justify-between">
                    <span class="font-medium text-gray-800">{{ $b->kode }} — {{ $b->nama }}</span>
                    <span class="font-semibold text-red-600 tabular-nums">Stok {{ $b->stok }} / Min {{ $b->stok_minimum }}</span>
                </div>
            @empty
                <p class="py-4 text-green-700">Semua stok barang aman.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Daftar Transaksi Periode Ini -->
<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    <div class="px-5 py-3.5 border-b border-gray-200 text-sm font-semibold text-gray-900">Daftar Transaksi Lunas</div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200 text-gray-500">
                <tr>
                    <th class="px-4 py-2.5 text-left">No. Transaksi</th>
                    <th class="px-4 py-2.5 text-left">Waktu</th>
                    <th class="px-4 py-2.5 text-left">Kasir</th>
                    <th class="px-4 py-2.5 text-left">Metode</th>
                    <th class="px-4 py-2.5 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($trxLunas as $t)
                    <tr>
                        <td class="px-4 py-2.5 font-semibold text-gray-900">{{ $t->no_transaksi }}</td>
                        <td class="px-4 py-2.5 text-gray-600">{{ $t->waktu->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-2.5 text-gray-700">{{ $t->shift->kasir->nama ?? '-' }}</td>
                        <td class="px-4 py-2.5 uppercase">{{ $t->metode_bayar }}</td>
                        <td class="px-4 py-2.5 text-right font-semibold tabular-nums">Rp{{ number_format($t->total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection