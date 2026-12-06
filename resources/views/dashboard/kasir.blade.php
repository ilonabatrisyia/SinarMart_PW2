@extends('layouts.app')
@section('title', 'Dashboard Kasir')
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-900">Dashboard Kasir</h1>
        <p class="text-xs text-gray-500 mt-0.5">
            {{ $shiftAktif ? 'Shift Aktif ' . auth()->user()->nama . ' — ' . $shiftAktif->waktu_buka->translatedFormat('l, d F Y') : 'Belum ada shift aktif saat ini' }}
        </p>
    </div>
    <div class="flex items-center gap-2.5">
        <a href="{{ route('shift.index') }}" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium rounded-lg px-4 py-2 text-xs transition">
            {{ $shiftAktif ? 'Tutup Shift' : 'Buka Shift' }}
        </a>
        <a href="{{ route('pos.index') }}" class="bg-[#C2410C] hover:bg-[#9A3412] text-white font-medium rounded-lg px-4 py-2 text-xs transition">Buka Kasir (POS)</a>
    </div>
</div>

<!-- 3 KPI Cards -->
<div class="bg-white border border-gray-200 rounded-xl grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-gray-200 mb-6">
    <div class="p-4">
        <div class="text-xs text-gray-500">Penjualan Shift</div>
        <div class="text-2xl font-bold text-gray-900 mt-1 tabular-nums">Rp{{ number_format($penjualanShift, 0, ',', '.') }}</div>
        <div class="text-xs text-gray-500 mt-1">{{ $jumlahTransaksiShift }} transaksi tercatat</div>
    </div>
    <div class="p-4">
        <div class="text-xs text-gray-500">Kas Laci Aktif</div>
        <div class="text-2xl font-bold text-[#C2410C] mt-1 tabular-nums">Rp{{ number_format($kasLaci, 0, ',', '.') }}</div>
        <div class="text-xs text-gray-500 mt-1">Modal awal + tunai</div>
    </div>
    <div class="p-4">
        <div class="text-xs text-gray-500">Kas Kecil</div>
        <div class="text-2xl font-bold text-gray-900 mt-1 tabular-nums">Rp{{ number_format($kasKecil, 0, ',', '.') }}</div>
        <div class="text-xs text-gray-500 mt-1">{{ $shiftReferensi->catatan_kas_kecil ?? 'Tidak ada pengeluaran' }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <!-- Transaksi Terakhir -->
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-gray-900">Transaksi Terakhir</h2>
            <span class="text-xs text-gray-500">{{ $transaksiShift->count() }} transaksi</span>
        </div>
        <div class="divide-y divide-gray-100 text-xs">
            @forelse($transaksiShift as $trx)
            <div class="py-3 flex items-center justify-between">
                <div>
                    <div class="font-semibold text-gray-900">{{ $trx->no_transaksi }}</div>
                    <div class="{{ $trx->status === 'diduga_duplikat' ? 'text-[#C2410C]' : 'text-gray-500' }} mt-0.5">
                        {{ strtoupper($trx->metode_bayar) }} · {{ $trx->waktu->format('H:i') }} · {{ $trx->status === 'diduga_duplikat' ? 'Diduga duplikat' : 'Lunas' }}
                    </div>
                </div>
                <span class="font-semibold text-gray-900 tabular-nums">Rp{{ number_format($trx->total, 0, ',', '.') }}</span>
            </div>
            @empty
            <p class="text-gray-500 py-4">Belum ada transaksi pada shift ini.</p>
            @endforelse
        </div>
        <div class="mt-4 text-right">
            <a href="{{ route('transaksi.index') }}" class="text-xs font-semibold text-[#C2410C] hover:underline">Detail Status →</a>
        </div>
    </div>

    <!-- Menu Cepat Kasir -->
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-gray-900">Menu Cepat Kasir</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $shiftAktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                {{ $shiftAktif ? 'Shift Aktif' : 'Shift Tutup' }}
            </span>
        </div>
        <div class="divide-y divide-gray-100 text-xs">
            <a href="{{ route('pos.index') }}" class="py-3.5 flex items-center justify-between font-medium text-gray-900 hover:text-[#C2410C]">
                <span>Transaksi Baru (POS)</span>
                <span>›</span>
            </a>
            <a href="{{ route('retur.index') }}" class="py-3.5 flex items-center justify-between font-medium text-gray-900 hover:text-[#C2410C]">
                <span>Catat Retur Barang</span>
                <span>›</span>
            </a>
            <a href="{{ route('shift.index') }}" class="py-3.5 flex items-center justify-between font-medium text-gray-900 hover:text-[#C2410C]">
                <span>Rekap & Tutup Shift</span>
                <span>›</span>
            </a>
        </div>
    </div>
</div>
@endsection
