@extends('layouts.app')
@section('title', 'Dashboard Gudang')
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-900">Dashboard Gudang</h1>
        <p class="text-xs text-gray-500 mt-0.5">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
    <div class="flex items-center gap-2.5">
        <a href="{{ route('barang.index') }}" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium rounded-lg px-4 py-2 text-xs transition">Kelola Barang</a>
        <a href="{{ route('penerimaan.index') }}" class="bg-[#C2410C] hover:bg-[#9A3412] text-white font-medium rounded-lg px-4 py-2 text-xs transition">Catat Penerimaan</a>
    </div>
</div>

<!-- 3 KPI Cards -->
<div class="bg-white border border-gray-200 rounded-xl grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-gray-200 mb-6">
    <div class="p-4">
        <div class="text-xs text-gray-500">Total Jenis Barang</div>
        <div class="text-2xl font-bold text-gray-900 mt-1 tabular-nums">{{ $totalJenisBarang }}</div>
        <div class="text-xs text-gray-500 mt-1">Aktif di katalog</div>
    </div>
    <div class="p-4">
        <div class="text-xs text-gray-500">Perlu Restok</div>
        <div class="text-2xl font-bold text-[#C2410C] mt-1 tabular-nums">{{ $stokMenipis->count() }}</div>
        <div class="text-xs text-red-600 mt-1">{{ $stokMenipis->pluck('kode')->join(' & ') ?: 'Semua aman' }} di bawah minimum</div>
    </div>
    <div class="p-4">
        <div class="text-xs text-gray-500">Penerimaan Pending</div>
        <div class="text-2xl font-bold text-gray-900 mt-1 tabular-nums">{{ $penerimaanPendingCount }}</div>
        <div class="text-xs text-gray-500 mt-1">Menunggu verifikasi Pemilik</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <!-- Stok Menipis -->
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-gray-900">Stok Menipis</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">{{ $stokMenipis->count() }} Item</span>
        </div>
        <div class="divide-y divide-gray-100 text-xs">
            @foreach($stokMenipis as $b)
            <div class="py-3 flex items-center justify-between">
                <div>
                    <div class="font-semibold text-gray-900">{{ $b->kode }} — {{ $b->nama }}</div>
                    <div class="text-red-600 mt-0.5">Stok: {{ $b->stok }} · Min: {{ $b->stok_minimum }}</div>
                </div>
                <a href="{{ route('penerimaan.index') }}" class="px-3.5 py-1.5 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white font-medium">Restok</a>
            </div>
            @endforeach
            @foreach($stokAman as $b)
            <div class="py-3 flex items-center justify-between">
                <div>
                    <div class="font-semibold text-gray-900">{{ $b->kode }} — {{ $b->nama }}</div>
                    <div class="text-gray-500 mt-0.5">Stok: {{ $b->stok }} · Min: {{ $b->stok_minimum }}</div>
                </div>
                <span class="text-green-700 font-semibold">Aman</span>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Penerimaan Terbaru -->
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-gray-900">Penerimaan Terbaru</h2>
            @if($penerimaanPendingCount > 0)
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">{{ $penerimaanPendingCount }} Pending</span>
            @endif
        </div>
        <div class="divide-y divide-gray-100 text-xs">
            @foreach($penerimaanTerbaru as $pen)
                @php $det = $pen->details->first(); @endphp
                <div class="py-3 flex items-center justify-between">
                    <div>
                        <div class="font-semibold text-gray-900">{{ $pen->no_faktur }}</div>
                        <div class="text-gray-500 mt-0.5">{{ $det->kode_barang ?? '' }} — {{ $det->barang->nama ?? '' }} (+{{ $det->jumlah_faktur ?? 0 }}) · {{ $pen->pemasok->nama ?? '' }}</div>
                    </div>
                    <span class="font-semibold {{ $pen->status_verifikasi === 'disetujui' ? 'text-green-700' : ($pen->status_verifikasi === 'ditolak' ? 'text-red-600' : 'text-[#C2410C]') }}">
                        {{ ucfirst($pen->status_verifikasi) }}
                    </span>
                </div>
            @endforeach
        </div>
        <div class="mt-4 text-right">
            <a href="{{ route('penerimaan.index') }}" class="text-xs font-semibold text-[#C2410C] hover:underline">Lihat Semua →</a>
        </div>
    </div>
</div>
@endsection
