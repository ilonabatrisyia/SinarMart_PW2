@extends('layouts.app')
@section('title', 'Retur Barang')
@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-gray-900">Retur Barang</h1>
    <p class="text-xs text-gray-500 mt-0.5">Maksimal 2 hari setelah pembelian dengan menyertakan nomor transaksi</p>
</div>

<!-- Form Ajukan Retur -->
<div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
    <h2 class="text-sm font-semibold text-gray-900 mb-4">Catat Pengajuan Retur</h2>
    <form action="{{ route('retur.store') }}" method="POST" class="space-y-4 text-xs">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3.5">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">No. Transaksi (≤ 2 Hari)</label>
                <input type="text" name="no_transaksi" list="trxList" placeholder="TRX-20261205-0007" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <datalist id="trxList">
                    @foreach($transaksis as $t)
                        <option value="{{ $t->no_transaksi }}">{{ $t->waktu->format('d/m H:i') }} — Rp{{ number_format($t->total, 0, ',', '.') }}</option>
                    @endforeach
                </datalist>
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Kode Barang</label>
                <input type="text" name="kode_barang" placeholder="Contoh: B003" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Jumlah Retur</label>
                <input type="number" name="jumlah" value="1" min="1" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Tindakan</label>
                <select name="tindakan" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white">
                    <option value="kembali_uang">Kembalikan Uang</option>
                    <option value="tukar_barang">Tukar Barang</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
            <div class="md:col-span-2">
                <label class="block font-semibold text-gray-700 mb-1">Alasan Retur</label>
                <input type="text" name="alasan" placeholder="Contoh: Tutup botol bocor / kemasan rusak" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Kondisi Barang</label>
                <select name="layak_jual" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white">
                    <option value="0">Rusak / Tidak Layak Jual (Kerugian)</option>
                    <option value="1">Layak Jual (Kembali ke Stok)</option>
                </select>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white text-xs font-semibold">Ajukan Retur</button>
        </div>
    </form>
</div>

<!-- Daftar Retur -->
<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200 text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-left font-medium">No. Retur</th>
                    <th class="px-4 py-3 text-left font-medium">Transaksi & Barang</th>
                    <th class="px-4 py-3 text-left font-medium">Alasan & Kondisi</th>
                    <th class="px-4 py-3 text-left font-medium">Status</th>
                    <th class="px-4 py-3 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($returs as $r)
                <tr>
                    <td class="px-4 py-3 font-semibold text-gray-900">{{ $r->no_retur }}</td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-900">{{ $r->kode_barang }} — {{ $r->barang->nama ?? '' }} ({{ $r->jumlah }}x)</div>
                        <div class="text-gray-500">{{ $r->transaksi->no_transaksi ?? '-' }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-gray-800">{{ $r->alasan }}</div>
                        <div class="{{ $r->layak_jual ? 'text-green-700' : 'text-red-600' }} mt-0.5">
                            {{ $r->layak_jual ? 'Layak jual (stok bertambah)' : 'Rusak (dicatat kerugian)' }} · {{ $r->tindakan === 'kembali_uang' ? 'Kembali uang' : 'Tukar barang' }}
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        @if($r->status === 'menunggu')
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-medium">Menunggu</span>
                        @elseif($r->status === 'disetujui')
                            <span class="px-2.5 py-0.5 rounded-full bg-green-100 text-green-700 font-medium">Disetujui</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 font-medium">Ditolak</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        @if($r->status === 'menunggu' && auth()->user()->peran === 'pemilik')
                            <div class="inline-flex gap-1.5">
                                <form action="{{ route('retur.tolak', $r) }}" method="POST">
                                    @csrf
                                    <button class="px-3 py-1 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">Tolak</button>
                                </form>
                                <form action="{{ route('retur.setujui', $r) }}" method="POST">
                                    @csrf
                                    <button class="px-3 py-1 rounded-md bg-[#C2410C] text-white font-medium hover:bg-[#9A3412]">Setujui</button>
                                </form>
                            </div>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada data retur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
