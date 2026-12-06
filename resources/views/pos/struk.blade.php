@php $pengaturan = \App\Models\Pengaturan::current(); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk {{ $transaksi->no_transaksi }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print { .no-print { display: none; } }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center p-6">
    <div class="bg-white border border-gray-300 rounded-lg p-6 w-full max-w-sm font-mono text-xs text-gray-900 shadow-sm">
        <div class="text-center font-bold text-sm uppercase">{{ $pengaturan->nama_toko }}</div>
        <div class="text-center text-gray-600 mb-3">{{ $pengaturan->alamat_toko }}</div>
        <div class="border-t border-dashed border-gray-400 my-2"></div>
        <div class="flex justify-between"><span>No  : {{ $transaksi->no_transaksi }}</span></div>
        <div>Tgl : {{ $transaksi->waktu->format('d/m/Y H:i') }}</div>
        <div>Kasir: {{ $transaksi->shift->kasir->nama ?? '-' }}</div>
        <div class="border-t border-dashed border-gray-400 my-2"></div>

        <div class="space-y-1.5">
            @foreach($transaksi->details as $d)
            <div class="flex justify-between">
                <span>{{ $d->barang->nama ?? $d->kode_barang }}</span>
                <span>{{ $d->jumlah }} x {{ number_format($d->harga_satuan, 0, ',', '.') }} = {{ number_format($d->jumlah * $d->harga_satuan, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>

        <div class="border-t border-dashed border-gray-400 my-2"></div>
        <div class="flex justify-between"><span>Subtotal</span><span>{{ number_format($transaksi->subtotal, 0, ',', '.') }}</span></div>
        @if($transaksi->diskon > 0)
        <div class="flex justify-between"><span>Diskon</span><span>-{{ number_format($transaksi->diskon, 0, ',', '.') }}</span></div>
        @endif
        <div class="flex justify-between font-bold text-sm mt-1"><span>TOTAL</span><span>{{ number_format($transaksi->total, 0, ',', '.') }}</span></div>
        <div class="flex justify-between mt-1"><span>{{ ucfirst($transaksi->metode_bayar) }}</span><span>{{ number_format($transaksi->nominal_bayar, 0, ',', '.') }}</span></div>
        <div class="flex justify-between"><span>Kembali</span><span>{{ number_format($transaksi->kembalian, 0, ',', '.') }}</span></div>
        <div class="border-t border-dashed border-gray-400 my-3"></div>
        <div class="text-center">Terima kasih, selamat belanja</div>
    </div>

    <div class="no-print mt-4 flex gap-3">
        <a href="{{ route('pos.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 bg-white text-xs font-medium text-gray-700">Kembali ke Kasir</a>
        <button onclick="window.print()" class="px-4 py-2 rounded-lg bg-[#C2410C] text-white text-xs font-semibold">Cetak Struk</button>
    </div>
</body>
</html>
