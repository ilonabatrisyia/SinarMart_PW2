@extends('layouts.app')
@section('title', 'Daftar Pemasok')
@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-gray-900">Daftar Pemasok</h1>
    <p class="text-xs text-gray-500 mt-0.5">Kelola pemasok tetap, pesanan restok, dan status pembayaran Toko Sinar Mart</p>
</div>

<div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
    <h2 class="text-sm font-semibold text-gray-900 mb-3">Tambah Pemasok</h2>
    <form action="{{ route('pemasok.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs items-end">
        @csrf
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Nama Pemasok</label>
            <input type="text" name="nama" required placeholder="Contoh: PT Sejahtera Abadi" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Kontak / Telepon</label>
            <input type="text" name="kontak" placeholder="0812-xxxx-xxxx" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>
        <button type="submit" class="px-4 py-2.5 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white font-semibold">Simpan Pemasok</button>
    </form>
</div>

<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    <table class="w-full text-xs">
        <thead class="bg-gray-50 border-b border-gray-200 text-gray-500">
            <tr>
                <th class="px-4 py-3 text-left font-medium">Nama Pemasok</th>
                <th class="px-4 py-3 text-left font-medium">Kontak</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($pemasoks as $p)
            <tr>
                <td class="px-4 py-3 font-semibold text-gray-900">{{ $p->nama }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $p->kontak ?: '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="bg-white border border-gray-200 rounded-xl p-5 mt-6">
    <h2 class="text-sm font-semibold text-gray-900 mb-3">Buat Pesanan Restok ke Pemasok</h2>
    <form action="{{ route('pemasok.pesan') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3 text-xs items-end">
        @csrf
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Pemasok Tujuan</label>
            <select name="pemasok_id" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white">
                @foreach($pemasoks as $p)
                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block font-semibold text-gray-700 mb-1">Barang</label>
            <select name="kode_barang" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white">
                @foreach($barangs as $b)
                    <option value="{{ $b->kode }}">{{ $b->kode }} — {{ $b->nama }} (Stok: {{ $b->stok }}/{{ $b->stok_minimum }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Jumlah Pesan</label>
            <input type="number" name="jumlah_pesan" value="24" min="1" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>
        <button type="submit" class="px-4 py-2.5 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white font-semibold">Kirim Pesanan</button>
        <div class="md:col-span-5">
            <input type="text" name="catatan" placeholder="Catatan untuk pemasok (opsional)" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs">
        </div>
    </form>

    @if($pesanans->isNotEmpty())
    <div class="mt-4 overflow-x-auto border-t border-gray-100 pt-3">
        <table class="w-full text-xs">
            <thead class="text-left text-gray-500">
                <tr>
                    <th class="py-2">No. Pesanan</th>
                    <th class="py-2">Pemasok</th>
                    <th class="py-2">Barang</th>
                    <th class="py-2 text-right">Jumlah</th>
                    <th class="py-2 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($pesanans as $po)
                <tr>
                    <td class="py-2 font-semibold">{{ $po->no_pesanan }}</td>
                    <td class="py-2">{{ $po->pemasok->nama ?? '-' }}</td>
                    <td class="py-2">{{ $po->kode_barang }} — {{ $po->barang->nama ?? '' }}</td>
                    <td class="py-2 text-right tabular-nums">{{ $po->jumlah_pesan }}</td>
                    <td class="py-2 text-right">
                        <span class="px-2 py-0.5 rounded-full font-medium {{ $po->status === 'dikirim' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ ucfirst($po->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

<div class="bg-white border border-gray-200 rounded-xl overflow-hidden mt-6">
    <div class="px-5 py-3.5 border-b border-gray-200 text-sm font-semibold text-gray-900">Data Pembayaran &amp; Utang Pemasok</div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200 text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-left font-medium">No. Faktur</th>
                    <th class="px-4 py-3 text-left font-medium">Pemasok</th>
                    <th class="px-4 py-3 text-left font-medium">Jatuh Tempo</th>
                    <th class="px-4 py-3 text-left font-medium">Status Bayar</th>
                    <th class="px-4 py-3 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($pembayarans as $p)
                <tr>
                    <td class="px-4 py-3 font-semibold text-gray-900">{{ $p->no_faktur }}</td>
                    <td class="px-4 py-3">{{ $p->pemasok->nama ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $p->jatuh_tempo ? $p->jatuh_tempo->format('d M Y') : '-' }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2.5 py-0.5 rounded-full font-medium {{ $p->status_bayar === 'belum_lunas' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                            {{ $p->status_bayar === 'belum_lunas' ? 'Utang / Belum Lunas' : ucfirst($p->status_bayar) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        @if($p->status_bayar === 'belum_lunas' && auth()->user()->peran === 'pemilik')
                            <form action="{{ route('penerimaan.lunasi', $p) }}" method="POST">
                                @csrf
                                <button class="px-3 py-1 rounded-md bg-[#C2410C] hover:bg-[#9A3412] text-white font-medium">Tandai Lunas</button>
                            </form>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
