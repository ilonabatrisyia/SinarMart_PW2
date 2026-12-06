@extends('layouts.app')
@section('title', 'Penerimaan Barang')
@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-gray-900">Penerimaan Barang</h1>
    <p class="text-xs text-gray-500 mt-0.5">Verifikasi faktur masuk sebelum stok bertambah</p>
</div>

<!-- Daftar Faktur -->
<div class="space-y-4 mb-6">
    @foreach($penerimaans as $pen)
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-gray-100">
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-semibold text-sm text-[#C2410C]">{{ $pen->no_faktur }}</span>
                    @if($pen->status_verifikasi === 'menunggu')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Menunggu</span>
                    @elseif($pen->status_verifikasi === 'disetujui')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Disetujui</span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Ditolak</span>
                    @endif
                </div>
                <div class="text-xs text-gray-500 mt-1">
                    {{ $pen->pemasok->nama ?? '' }} · {{ $pen->tanggal->format('d M Y') }}
                    @if($pen->jatuh_tempo) · Tempo {{ $pen->jatuh_tempo->format('d M') }} @endif
                    · {{ ucfirst(str_replace('_', ' ', $pen->status_bayar)) }}
                </div>
            </div>

            @if($pen->status_verifikasi === 'menunggu' && auth()->user()->peran === 'pemilik')
                @php $baikTotal = $pen->details->sum('jumlah_baik'); @endphp
                <div class="flex gap-2">
                    <form action="{{ route('penerimaan.tolak', $pen) }}" method="POST">
                        @csrf
                        <button class="px-3.5 py-1.5 rounded-lg border border-gray-300 text-xs font-medium text-gray-700 hover:bg-gray-50">Tolak</button>
                    </form>
                    <form action="{{ route('penerimaan.setujui', $pen) }}" method="POST">
                        @csrf
                        <button class="px-4 py-1.5 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white text-xs font-semibold">Setujui (+{{ $baikTotal }})</button>
                    </form>
                </div>
            @endif
        </div>

        <div class="overflow-x-auto mt-3">
            <table class="w-full text-xs">
                <thead>
                    <tr class="text-left text-gray-500 border-b border-gray-100">
                        <th class="py-2">Kode</th>
                        <th class="py-2">Barang</th>
                        <th class="py-2 text-right">Faktur</th>
                        <th class="py-2 text-right">Baik</th>
                        <th class="py-2 text-right">Rusak</th>
                        <th class="py-2 pl-4">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($pen->details as $d)
                    <tr>
                        <td class="py-2.5 font-semibold">{{ $d->kode_barang }}</td>
                        <td class="py-2.5">{{ $d->barang->nama ?? '' }}</td>
                        <td class="py-2.5 text-right tabular-nums">{{ $d->jumlah_faktur }}</td>
                        <td class="py-2.5 text-right tabular-nums text-green-700 font-semibold">{{ $d->jumlah_baik }}</td>
                        <td class="py-2.5 text-right tabular-nums text-red-600 font-semibold">{{ $d->jumlah_rusak }}</td>
                        <td class="py-2.5 pl-4 text-gray-500">{{ $d->catatan ?: '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
</div>

@if($pesananDikirim->isNotEmpty())
<div class="bg-amber-50/70 border border-amber-200 rounded-xl p-5 mb-6">
    <h2 class="text-sm font-semibold text-gray-900 mb-3">Kiriman dari Pemasok (Siap Dicatat ke Penerimaan)</h2>
    <div class="divide-y divide-amber-200/70 text-xs">
        @foreach($pesananDikirim as $po)
        <div class="py-2.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <span class="font-semibold text-[#C2410C]">{{ $po->no_pesanan }}</span>
                <span class="text-gray-700 ml-1">· {{ $po->pemasok->nama ?? '-' }} · <strong>{{ $po->kode_barang }} — {{ $po->barang->nama ?? '' }}</strong> ({{ $po->jumlah_pesan }} unit)</span>
            </div>
            <button type="button"
                onclick="isiDariPesanan({{ $po->id }}, {{ $po->pemasok_id }}, '{{ $po->kode_barang }}', {{ $po->jumlah_pesan }})"
                class="px-3.5 py-1.5 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white font-semibold w-fit">
                Isi ke Form ↓
            </button>
        </div>
        @endforeach
    </div>
</div>
@endif

<!-- Catat Penerimaan Baru -->
<div class="bg-white border border-gray-200 rounded-xl p-5">
    <h2 class="text-sm font-semibold text-gray-900 mb-4">Catat Penerimaan Baru</h2>
    <form action="{{ route('penerimaan.store') }}" method="POST" class="space-y-4 text-xs">
        @csrf
        <input type="hidden" name="pesanan_id" id="fPesananId">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-3.5">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">No. Faktur</label>
                <input type="text" name="no_faktur" value="{{ old('no_faktur', $nextNo) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Pemasok</label>
                <select name="pemasok_id" id="fPemasok" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white">
                    @foreach($pemasoks as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Status Bayar</label>
                <select name="status_bayar" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white">
                    <option value="belum_lunas">Belum Lunas (Tempo)</option>
                    <option value="tunai">Tunai</option>
                    <option value="lunas">Lunas</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Jatuh Tempo (jika Tempo)</label>
                <input type="date" name="jatuh_tempo" value="{{ old('jatuh_tempo', now()->addDays(14)->toDateString()) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-3.5 pt-2 border-t border-gray-100">
            <div class="md:col-span-2">
                <label class="block font-semibold text-gray-700 mb-1">Barang</label>
                <select name="kode_barang" id="fBarang" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white">
                    @foreach($barangs as $b)
                        <option value="{{ $b->kode }}">{{ $b->kode }} — {{ $b->nama }} (Stok: {{ $b->stok }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Jumlah Faktur</label>
                <input type="number" name="jumlah_faktur" id="fFaktur" value="{{ old('jumlah_faktur', 24) }}" min="1" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Jumlah Baik</label>
                <input type="number" name="jumlah_baik" id="fBaik" value="{{ old('jumlah_baik', 24) }}" min="0" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Jumlah Rusak</label>
                <input type="number" name="jumlah_rusak" id="fRusak" value="{{ old('jumlah_rusak', 0) }}" min="0" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 mb-1">Catatan Kondisi</label>
            <input type="text" name="catatan" placeholder="Opsional, misal: 2 botol penyok/segel terbuka" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white text-xs font-semibold">Ajukan Verifikasi</button>
        </div>
    </form>
</div>

<script>
    function isiDariPesanan(pesananId, pemasokId, kodeBarang, jumlah) {
        document.getElementById('fPesananId').value = pesananId;
        document.getElementById('fPemasok').value = pemasokId;
        document.getElementById('fBarang').value = kodeBarang;
        document.getElementById('fFaktur').value = jumlah;
        document.getElementById('fBaik').value = jumlah;
        document.getElementById('fRusak').value = 0;
        document.getElementById('fFaktur').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
</script>
@endsection
