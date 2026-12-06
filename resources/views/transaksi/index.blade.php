@extends('layouts.app')
@section('title', 'Status Transaksi')
@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-gray-900">Status Transaksi</h1>
    <p class="text-xs text-gray-500 mt-0.5">Transaksi lunas terkunci · {{ $duplikatCount }} diduga duplikat</p>
</div>

<!-- Tabel Transaksi -->
<div class="bg-white border border-gray-200 rounded-xl overflow-hidden mb-6">
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200 text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-left font-medium">No. Transaksi</th>
                    <th class="px-4 py-3 text-left font-medium">Waktu & Kasir</th>
                    <th class="px-4 py-3 text-right font-medium">Total</th>
                    <th class="px-4 py-3 text-left font-medium">Metode</th>
                    <th class="px-4 py-3 text-left font-medium">Status</th>
                    <th class="px-4 py-3 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($transaksis as $trx)
                <tr class="{{ $trx->status === 'diduga_duplikat' ? 'bg-red-50/40' : '' }}">
                    <td class="px-4 py-3 font-semibold {{ $trx->status === 'diduga_duplikat' ? 'text-red-600' : 'text-gray-900' }}">
                        <a href="{{ route('transaksi.struk', $trx) }}" class="hover:underline">{{ $trx->no_transaksi }}</a>
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ $trx->waktu->format('H:i:s') }} · {{ $trx->shift->kasir->nama ?? '-' }}</td>
                    <td class="px-4 py-3 text-right font-semibold tabular-nums">Rp{{ number_format($trx->total, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 uppercase">{{ $trx->metode_bayar }}</td>
                    <td class="px-4 py-3">
                        @if($trx->status === 'diduga_duplikat')
                            <span class="text-red-600 font-semibold">Diduga Duplikat</span>
                        @else
                            <span class="text-green-700 font-semibold">Lunas</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        <button type="button"
                            onclick="openAlasanModal({{ $trx->id }}, '{{ $trx->no_transaksi }}', '{{ $trx->status }}')"
                            class="px-3 py-1 rounded-md text-xs font-medium {{ $trx->status === 'diduga_duplikat' ? 'bg-[#C2410C] text-white' : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50' }}">
                            {{ $trx->status === 'diduga_duplikat' ? 'Catat Alasan' : 'Catatan' }}
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Jejak Perubahan (Audit Log) -->
<div class="bg-white border border-gray-200 rounded-xl p-5">
    <h2 class="text-sm font-semibold text-gray-900 mb-3">Jejak Perubahan (Audit Log)</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="text-left text-gray-500 border-b border-gray-200">
                    <th class="py-2 pr-3">Waktu</th>
                    <th class="py-2 pr-3">Pengguna</th>
                    <th class="py-2 pr-3">Aksi</th>
                    <th class="py-2 pr-3">Perubahan</th>
                    <th class="py-2">Alasan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($auditLogs as $log)
                <tr>
                    <td class="py-2.5 pr-3 font-semibold text-gray-800 tabular-nums">{{ $log->waktu->format('H:i:s') }}</td>
                    <td class="py-2.5 pr-3 text-gray-700">{{ $log->pengguna->nama ?? 'Sistem' }}</td>
                    <td class="py-2.5 pr-3 text-gray-800">{{ $log->aksi }}</td>
                    <td class="py-2.5 pr-3 {{ str_contains($log->nilai_baru ?? '', 'duplikat') ? 'text-red-600 font-medium' : 'text-gray-700' }}">
                        {{ $log->nilai_lama ? $log->nilai_lama . ' → ' : '' }}{{ $log->nilai_baru }}
                    </td>
                    <td class="py-2.5 text-gray-500">{{ $log->alasan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Catat Alasan / Tandai Duplikat -->
<div id="alasanModal" class="fixed inset-0 z-50 hidden bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
        <h3 class="text-base font-semibold text-gray-900 mb-1" id="modalTrxTitle">Catatan Transaksi</h3>
        <p class="text-xs text-gray-500 mb-4">Transaksi lunas tidak boleh diubah/dihapus. Catatan akan tersimpan permanen di Audit Log.</p>

        <form id="alasanForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Alasan / Keterangan</label>
                <textarea name="alasan" rows="3" required placeholder="Contoh: Jaringan terputus lalu kirim ulang, hanya 1 struk fisik tercetak"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs"></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('alasanModal').classList.add('hidden')" class="px-4 py-2 rounded-lg border border-gray-300 text-xs font-medium">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#C2410C] text-white text-xs font-semibold">Simpan ke Audit Log</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAlasanModal(id, noTrx, status) {
        document.getElementById('modalTrxTitle').innerText = (status === 'diduga_duplikat' ? 'Klarifikasi Duplikat: ' : 'Catat Audit: ') + noTrx;
        document.getElementById('alasanForm').action = '/transaksi/' + id + '/duplikat';
        document.getElementById('alasanModal').classList.remove('hidden');
    }
</script>
@endsection
