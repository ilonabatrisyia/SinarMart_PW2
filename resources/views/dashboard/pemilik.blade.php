@extends('layouts.app')
@section('title', 'Dashboard Pemilik')
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-900">Dashboard Pemilik</h1>
        <p class="text-xs text-gray-500 mt-0.5">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
    <div class="flex items-center gap-2.5">
        <a href="{{ route('shift.index') }}" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium rounded-lg px-4 py-2 text-xs transition">Rekap Shift</a>
        <a href="{{ route('penerimaan.index') }}" class="bg-[#C2410C] hover:bg-[#9A3412] text-white font-medium rounded-lg px-4 py-2 text-xs transition">Verifikasi Faktur</a>
    </div>
</div>

<!-- 4 KPI Cards -->
<div class="bg-white border border-gray-200 rounded-xl grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-gray-200 mb-6">
    <div class="p-4">
        <div class="text-xs text-gray-500">Penjualan Hari Ini</div>
        <div class="text-2xl font-bold text-gray-900 mt-1 tabular-nums">Rp{{ number_format($penjualanHariIni, 0, ',', '.') }}</div>
        <div class="text-xs text-gray-500 mt-1">Tunai {{ $tunaiPct }}% · QRIS {{ $qrisPct }}%</div>
    </div>
    <div class="p-4">
        <div class="text-xs text-gray-500">Total Transaksi</div>
        <div class="text-2xl font-bold text-gray-900 mt-1 tabular-nums">{{ $totalTransaksi }}</div>
        <div class="text-xs {{ $duplikatCount > 0 ? 'text-red-600' : 'text-gray-500' }} mt-1">{{ $duplikatCount }} diduga duplikat</div>
    </div>
    <div class="p-4">
        <div class="text-xs text-gray-500">Laba Kotor</div>
        <div class="text-2xl font-bold text-gray-900 mt-1 tabular-nums">Rp{{ number_format($labaKotor, 0, ',', '.') }}</div>
        <div class="text-xs text-green-700 mt-1">Margin {{ $margin }}%</div>
    </div>
    <div class="p-4">
        <div class="text-xs text-gray-500">Perlu Tinjauan</div>
        <div class="text-2xl font-bold text-[#C2410C] mt-1 tabular-nums">{{ $perluTinjauanCount }} Item</div>
        <div class="text-xs text-gray-500 mt-1">{{ $penerimaanPending->count() }} faktur, {{ $returPending->count() }} retur, {{ $shiftSelisih->count() }} shift</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <!-- Verifikasi Penerimaan -->
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-gray-900">Verifikasi Penerimaan</h2>
            @if($penerimaanPending->isNotEmpty())
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Menunggu</span>
            @endif
        </div>
        @forelse($penerimaanPending->take(2) as $pen)
            @php $det = $pen->details->first(); @endphp
            <div class="space-y-2.5 text-xs border-b border-gray-100 pb-4 mb-4 last:border-0 last:pb-0 last:mb-0">
                <div class="flex justify-between">
                    <span class="text-gray-500">No. Faktur</span>
                    <span class="font-semibold text-gray-900">{{ $pen->no_faktur }}</span>
                </div>
                @if($det)
                <div class="flex justify-between">
                    <span class="text-gray-500">Barang</span>
                    <span class="font-medium text-gray-900">{{ $det->kode_barang }} — {{ $det->barang->nama ?? '' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Jumlah</span>
                    <span class="text-gray-900">{{ $det->jumlah_faktur }} unit ({{ $det->jumlah_baik }} baik, {{ $det->jumlah_rusak }} rusak)</span>
                </div>
                @endif
                <div class="flex justify-end gap-2 pt-2">
                    <form action="{{ route('penerimaan.tolak', $pen) }}" method="POST">
                        @csrf
                        <button class="px-3.5 py-1.5 rounded-lg border border-gray-300 text-xs font-medium text-gray-700 hover:bg-gray-50">Tolak</button>
                    </form>
                    <form action="{{ route('penerimaan.setujui', $pen) }}" method="POST">
                        @csrf
                        <button class="px-3.5 py-1.5 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white text-xs font-medium">Setujui (+{{ $det->jumlah_baik ?? 0 }})</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-xs text-gray-500">Semua faktur penerimaan sudah diverifikasi.</p>
        @endforelse
    </div>

    <!-- Perlu Tinjauan -->
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-gray-900">Perlu Tinjauan</h2>
            <span class="text-xs font-semibold text-[#C2410C]">{{ $perluTinjauanCount }} Item</span>
        </div>
        <div class="divide-y divide-gray-100 text-xs">
            @if($duplikatCount > 0)
            <div class="py-2.5 flex items-center justify-between">
                <div>
                    <div class="font-semibold text-gray-900">Transaksi Diduga Duplikat ({{ $duplikatCount }})</div>
                    <div class="text-red-600 mt-0.5">Perlu pemeriksaan & catatan audit</div>
                </div>
                <a href="{{ route('transaksi.index') }}" class="px-3 py-1.5 rounded-lg border border-gray-300 font-medium text-gray-700 hover:bg-gray-50">Periksa</a>
            </div>
            @endif
            @foreach($returPending->take(2) as $ret)
            <div class="py-2.5 flex items-center justify-between">
                <div>
                    <div class="font-semibold text-gray-900">Retur {{ $ret->jumlah }} {{ $ret->barang->nama ?? $ret->kode_barang }} ({{ $ret->kode_barang }})</div>
                    <div class="text-gray-500 mt-0.5">{{ $ret->alasan }}</div>
                </div>
                <a href="{{ route('retur.index') }}" class="px-3 py-1.5 rounded-lg border border-gray-300 font-medium text-gray-700 hover:bg-gray-50">Tinjau</a>
            </div>
            @endforeach
            @foreach($shiftSelisih->take(2) as $sh)
            <div class="py-2.5 flex items-center justify-between">
                <div>
                    <div class="font-semibold text-gray-900">Shift {{ $sh->kasir->nama ?? 'Kasir' }} (Terkunci)</div>
                    <div class="text-gray-500 mt-0.5">Fisik Rp{{ number_format($sh->uang_fisik ?? 0, 0, ',', '.') }} · {{ $sh->catatan_kas_kecil ?? 'Selisih Rp' . number_format($sh->selisih ?? 0, 0, ',', '.') }}</div>
                </div>
                <a href="{{ route('shift.index') }}" class="px-3 py-1.5 rounded-lg border border-gray-300 font-medium text-gray-700 hover:bg-gray-50">Detail</a>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Daftar Stok Barang -->
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-semibold text-gray-900">Daftar Stok Barang</h2>
            <span class="text-xs font-semibold text-red-600">{{ $menipisCount }} Menipis</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="text-left text-gray-500 border-b border-gray-200">
                        <th class="py-2">Kode</th>
                        <th class="py-2">Barang</th>
                        <th class="py-2 text-right">Stok</th>
                        <th class="py-2 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($barangs as $b)
                    <tr>
                        <td class="py-2.5 font-mono text-gray-700">{{ $b->kode }}</td>
                        <td class="py-2.5 text-gray-900 font-medium">{{ $b->nama }}</td>
                        <td class="py-2.5 text-right tabular-nums {{ $b->isMenipis() ? 'text-red-600 font-semibold' : 'text-gray-700' }}">{{ $b->stok }} / {{ $b->stok_minimum }}</td>
                        <td class="py-2.5 text-right">
                            @if($b->isMenipis())
                                <span class="text-red-600 font-semibold">Menipis</span>
                            @else
                                <span class="text-green-700 font-medium">Aman</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Barang Terlaris Hari Ini -->
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-semibold text-gray-900">Barang Terlaris Hari Ini</h2>
            <span class="text-xs text-gray-400">Unit terjual</span>
        </div>
        <div class="divide-y divide-gray-100 text-xs">
            @forelse($barangTerlaris as $item)
            <div class="py-2.5 flex items-center justify-between">
                <span class="text-gray-800 font-medium">{{ $item->kode_barang }} — {{ $item->barang->nama ?? '' }}</span>
                <span class="font-semibold text-gray-900 tabular-nums">{{ $item->total_qty }} unit · Rp{{ number_format($item->total_omzet, 0, ',', '.') }}</span>
            </div>
            @empty
            <p class="text-gray-500 py-4">Belum ada data penjualan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
