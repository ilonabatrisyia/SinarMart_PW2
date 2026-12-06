@extends('layouts.app')
@section('title', 'Shift & Tutup Kasir')
@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-gray-900">{{ auth()->user()->peran === 'kasir' ? 'Tutup Shift Kasir' : 'Laporan & Rekap Shift' }}</h1>
    <p class="text-xs text-gray-500 mt-0.5">Satu kasir hanya boleh memiliki satu shift terbuka; shift yang ditutup otomatis terkunci</p>
</div>

@if(!$shiftAktif && in_array(auth()->user()->peran, ['kasir', 'pemilik']))
<!-- Buka Shift -->
<div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
    <h2 class="text-sm font-semibold text-gray-900 mb-3">Buka Shift Baru</h2>
    <form action="{{ route('shift.buka') }}" method="POST" class="flex flex-col sm:flex-row sm:items-end gap-3 text-xs">
        @csrf
        <div class="flex-1 max-w-xs">
            <label class="block font-semibold text-gray-700 mb-1">Modal Awal Laci (Rp)</label>
            <input type="number" name="modal_awal" value="200000" min="0" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm tabular-nums">
        </div>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white font-semibold">Buka Shift & Masuk POS</button>
    </form>
</div>
@endif

@if($shiftAktif && $ringkasanAktif)
<!-- Tutup Shift Aktif -->
<div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-sm font-semibold text-gray-900">Shift Aktif Saat Ini (Dibuka {{ $shiftAktif->waktu_buka->format('d/m H:i') }})</h2>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Terbuka</span>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5 text-xs">
        <div class="p-3 rounded-lg bg-gray-50">
            <div class="text-gray-500">Modal Awal</div>
            <div class="font-bold text-sm mt-0.5 tabular-nums">Rp{{ number_format($shiftAktif->modal_awal, 0, ',', '.') }}</div>
        </div>
        <div class="p-3 rounded-lg bg-gray-50">
            <div class="text-gray-500">Penjualan Tunai</div>
            <div class="font-bold text-sm mt-0.5 tabular-nums">Rp{{ number_format($ringkasanAktif['tunai'], 0, ',', '.') }}</div>
        </div>
        <div class="p-3 rounded-lg bg-gray-50">
            <div class="text-gray-500">QRIS & Transfer</div>
            <div class="font-bold text-sm mt-0.5 tabular-nums">Rp{{ number_format($ringkasanAktif['qris'] + $ringkasanAktif['transfer'], 0, ',', '.') }}</div>
        </div>
        <div class="p-3 rounded-lg bg-amber-50 border border-amber-200">
            <div class="text-amber-800">Uang Seharusnya (Tunai)</div>
            <div class="font-bold text-sm text-[#C2410C] mt-0.5 tabular-nums">Rp{{ number_format($ringkasanAktif['uang_seharusnya'], 0, ',', '.') }}</div>
        </div>
    </div>

    <form action="{{ route('shift.tutup', $shiftAktif) }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3.5 text-xs items-end">
        @csrf
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Uang Fisik di Laci (Rp)</label>
            <input type="number" name="uang_fisik" value="{{ $ringkasanAktif['uang_seharusnya'] }}" min="0" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm tabular-nums">
        </div>
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Kas Kecil / Pengeluaran (Rp)</label>
            <input type="number" name="kas_kecil" value="0" min="0" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm tabular-nums">
        </div>
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Keterangan Kas Kecil</label>
            <input type="text" name="catatan_kas_kecil" placeholder="Contoh: beli plastik Rp5.000" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>
        <div>
            <button type="submit" onclick="return confirm('Shift yang ditutup akan dikunci permanen. Lanjutkan?')" class="w-full px-4 py-2.5 rounded-lg bg-[#FEF08A] hover:bg-yellow-300 text-gray-900 font-semibold">Tutup & Kunci Shift</button>
        </div>
    </form>
</div>
@endif

<!-- Riwayat Shift -->
<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200 text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-left font-medium">Kasir & Waktu</th>
                    <th class="px-4 py-3 text-right font-medium">Modal Awal</th>
                    <th class="px-4 py-3 text-right font-medium">Uang Fisik</th>
                    <th class="px-4 py-3 text-right font-medium">Selisih</th>
                    <th class="px-4 py-3 text-left font-medium">Status & Klarifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($shifts as $s)
                <tr>
                    <td class="px-4 py-3">
                        <div class="font-semibold text-gray-900">{{ $s->kasir->nama ?? '-' }}</div>
                        <div class="text-gray-500">{{ $s->waktu_buka->format('d/m/Y H:i') }} — {{ $s->waktu_tutup ? $s->waktu_tutup->format('H:i') : 'Aktif' }}</div>
                    </td>
                    <td class="px-4 py-3 text-right tabular-nums">Rp{{ number_format($s->modal_awal, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right tabular-nums">{{ $s->uang_fisik !== null ? 'Rp' . number_format($s->uang_fisik, 0, ',', '.') : '-' }}</td>
                    <td class="px-4 py-3 text-right tabular-nums font-semibold {{ ($s->selisih ?? 0) !== 0 ? 'text-red-600' : 'text-green-700' }}">
                        {{ $s->selisih !== null ? 'Rp' . number_format($s->selisih, 0, ',', '.') : '-' }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-medium {{ $s->terkunci ? 'bg-gray-100 text-gray-700' : 'bg-green-100 text-green-700' }}">
                                {{ $s->terkunci ? 'Terkunci' : 'Terbuka' }}
                            </span>
                            @if($s->catatan_klarifikasi)
                                <span class="text-gray-600">{{ $s->catatan_klarifikasi }}</span>
                            @endif
                        </div>
                        @if($s->terkunci && auth()->user()->peran === 'pemilik')
                            <form action="{{ route('shift.klarifikasi', $s) }}" method="POST" class="mt-2 flex gap-1.5">
                                @csrf
                                <input type="text" name="catatan_klarifikasi" placeholder="Tambah catatan klarifikasi..." required class="flex-1 rounded border border-gray-300 px-2.5 py-1 text-xs">
                                <button class="px-3 py-1 rounded bg-gray-800 text-white text-xs">Simpan</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
