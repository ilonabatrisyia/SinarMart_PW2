@extends('layouts.app')
@section('title', 'Portal Pemasok')
@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-gray-900">Portal Pemasok — {{ $user->pemasok->nama ?? $user->nama }}</h1>
    <p class="text-xs text-gray-500 mt-0.5">Pantau pesanan restok, status penerimaan (baik/rusak), dan status pembayaran faktur Anda</p>
</div>

<div class="bg-white border border-gray-200 rounded-xl grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-gray-200 mb-6">
    <div class="p-4">
        <div class="text-xs text-gray-500">Permintaan Restok Toko</div>
        <div class="text-2xl font-bold text-[#C2410C] mt-1 tabular-nums">{{ $pesananRestok->count() }} Barang</div>
        <div class="text-xs text-gray-500 mt-1">Stok di bawah batas minimum</div>
    </div>
    <div class="p-4">
        <div class="text-xs text-gray-500">Faktur Belum Lunas</div>
        <div class="text-2xl font-bold text-gray-900 mt-1 tabular-nums">{{ $totalBelumLunas }} Faktur</div>
        <div class="text-xs text-gray-500 mt-1">Sesuai catatan pemilik toko</div>
    </div>
    <div class="p-4">
        <div class="text-xs text-gray-500">Total Barang Rusak Tercatat</div>
        <div class="text-2xl font-bold text-red-600 mt-1 tabular-nums">{{ $totalBarangRusak }} Unit</div>
        <div class="text-xs text-gray-500 mt-1">Perlu tindak lanjut / retur pemasok</div>
    </div>
</div>

<div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
    <h2 class="text-sm font-semibold text-gray-900 mb-3">Daftar Pesanan Restok (Stok Menipis)</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="text-left text-gray-500 border-b border-gray-200">
                <tr>
                    <th class="py-2">Kode</th>
                    <th class="py-2">Nama Barang</th>
                    <th class="py-2 text-right">Stok Saat Ini</th>
                    <th class="py-2 text-right">Batas Minimum</th>
                    <th class="py-2 text-right">Saran Kirim</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pesananRestok as $b)
                <tr>
                    <td class="py-2.5 font-semibold text-[#C2410C]">{{ $b->kode }}</td>
                    <td class="py-2.5 font-medium text-gray-900">{{ $b->nama }}</td>
                    <td class="py-2.5 text-right text-red-600 font-semibold tabular-nums">{{ $b->stok }} {{ $b->satuan }}</td>
                    <td class="py-2.5 text-right tabular-nums">{{ $b->stok_minimum }} {{ $b->satuan }}</td>
                    <td class="py-2.5 text-right font-semibold text-gray-900 tabular-nums">+{{ max(10, ($b->stok_minimum * 2) - $b->stok) }} {{ $b->satuan }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-4 text-center text-gray-500">Tidak ada barang yang perlu direstok saat ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
    <h2 class="text-sm font-semibold text-gray-900 mb-3">Pesanan Restok dari Toko untuk Anda</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="text-left text-gray-500 border-b border-gray-200">
                <tr>
                    <th class="py-2">No. Pesanan</th>
                    <th class="py-2">Barang</th>
                    <th class="py-2 text-right">Jumlah Pesan</th>
                    <th class="py-2 pl-4">Catatan</th>
                    <th class="py-2 text-right">Aksi / Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pesanans as $po)
                <tr>
                    <td class="py-2.5 font-semibold text-[#C2410C]">{{ $po->no_pesanan }}</td>
                    <td class="py-2.5 font-medium">{{ $po->kode_barang }} — {{ $po->barang->nama ?? '' }}</td>
                    <td class="py-2.5 text-right font-semibold tabular-nums">{{ $po->jumlah_pesan }} {{ $po->barang->satuan ?? '' }}</td>
                    <td class="py-2.5 pl-4 text-gray-500">{{ $po->catatan ?: '-' }}</td>
                    <td class="py-2.5 text-right">
                        @if($po->status === 'dipesan')
                            <form action="{{ route('portal.pemasok.kirim', $po) }}" method="POST">
                                @csrf
                                <button class="px-3 py-1 rounded-md bg-[#C2410C] hover:bg-[#9A3412] text-white font-medium">Konfirmasi Pengiriman</button>
                            </form>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-green-100 text-green-700 font-medium">Dikirim ({{ $po->waktu_konfirmasi?->format('d/m H:i') }})</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-4 text-center text-gray-500">Belum ada pesanan khusus dari toko.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="space-y-4">
    <h2 class="text-sm font-semibold text-gray-900">Riwayat Penerimaan, Barang Rusak &amp; Status Pembayaran Anda</h2>
    @forelse($penerimaans as $pen)
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-gray-100">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-semibold text-sm text-[#C2410C]">{{ $pen->no_faktur }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $pen->status_verifikasi === 'disetujui' ? 'bg-green-100 text-green-700' : ($pen->status_verifikasi === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                        Verifikasi: {{ ucfirst($pen->status_verifikasi) }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $pen->status_bayar === 'lunas' || $pen->status_bayar === 'tunai' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $pen->status_bayar === 'belum_lunas' ? 'Utang / Belum Lunas' : ucfirst($pen->status_bayar) }}
                    </span>
                </div>
                <div class="text-xs text-gray-500 mt-1">
                    Tanggal: {{ $pen->tanggal->format('d M Y') }}
                    @if($pen->jatuh_tempo) · Jatuh Tempo: <strong>{{ $pen->jatuh_tempo->format('d M Y') }}</strong> @endif
                </div>
            </div>

            <div>
                @if($pen->konfirmasi_pemasok)
                    <span class="px-3 py-1.5 rounded-lg bg-green-50 border border-green-200 text-green-700 text-xs font-medium">
                        ✓ Pengiriman Dikonfirmasi ({{ $pen->waktu_konfirmasi_pemasok?->format('d/m H:i') }})
                    </span>
                @else
                    <form action="{{ route('portal.pemasok.konfirmasi', $pen) }}" method="POST">
                        @csrf
                        <button class="px-4 py-2 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white text-xs font-semibold">
                            Konfirmasi Pengiriman
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <table class="w-full text-xs mt-3">
            <thead>
                <tr class="text-left text-gray-500 border-b border-gray-100">
                    <th class="py-2">Barang</th>
                    <th class="py-2 text-right">Faktur</th>
                    <th class="py-2 text-right">Baik</th>
                    <th class="py-2 text-right">Rusak</th>
                    <th class="py-2 pl-4">Catatan Kondisi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($pen->details as $d)
                <tr>
                    <td class="py-2 font-medium">{{ $d->kode_barang }} — {{ $d->barang->nama ?? '' }}</td>
                    <td class="py-2 text-right tabular-nums">{{ $d->jumlah_faktur }}</td>
                    <td class="py-2 text-right tabular-nums text-green-700 font-semibold">{{ $d->jumlah_baik }}</td>
                    <td class="py-2 text-right tabular-nums text-red-600 font-semibold">{{ $d->jumlah_rusak }}</td>
                    <td class="py-2 pl-4 text-gray-500">{{ $d->catatan ?: '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @empty
    <div class="bg-white border border-gray-200 rounded-xl p-6 text-center text-xs text-gray-500">
        Belum ada riwayat faktur penerimaan untuk pemasok ini.
    </div>
    @endforelse
</div>
@endsection