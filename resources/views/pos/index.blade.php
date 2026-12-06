@php $pengaturan = \App\Models\Pengaturan::current(); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layar Kasir (POS) — {{ $pengaturan->nama_toko }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="bg-[#F9FAFB] text-gray-900 min-h-screen flex flex-col">
    <!-- Top Bar -->
    <header class="bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}" title="Kembali ke Dashboard" class="p-2 rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </a>
            <x-store-logo class="h-8 w-8" />
            <div class="text-sm">
                <span class="font-semibold text-gray-900">{{ $pengaturan->nama_singkat }}</span>
                <span class="text-gray-500 ml-1">· Shift {{ $shiftAktif->kasir->nama ?? auth()->user()->nama }} (Modal Rp{{ number_format($shiftAktif->modal_awal, 0, ',', '.') }})</span>
            </div>
        </div>
        <span class="px-3 py-1 rounded-md bg-[#FEF08A] text-xs font-semibold text-gray-900">Kasir: {{ auth()->user()->nama }}</span>
    </header>

    @if($errors->any())
        <div class="mx-4 mt-3 rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-xs text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Main POS Split Layout -->
    <div class="flex-1 flex flex-col lg:flex-row overflow-hidden">
        <!-- Left Cart Panel -->
        <div class="w-full lg:w-96 bg-white border-r border-gray-200 flex flex-col justify-between">
            <div>
                <div class="px-5 py-3.5 border-b border-gray-200 flex items-center justify-between text-xs">
                    <span class="font-semibold text-[#C2410C]">{{ $nextTrx }}</span>
                    <span class="text-gray-500">{{ now()->format('H:i') }} WIB</span>
                </div>

                <!-- Metode Bayar -->
                <div class="px-5 py-3 border-b border-gray-200 flex items-center justify-between text-xs">
                    <span class="text-gray-600">Pembayaran:</span>
                    <div class="flex gap-1.5" id="metodeButtons">
                        <button type="button" data-metode="tunai" onclick="setMetode('tunai')" class="metode-btn px-3 py-1 rounded-md font-medium bg-[#FEF08A] text-gray-900">Tunai</button>
                        <button type="button" data-metode="qris" onclick="setMetode('qris')" class="metode-btn px-3 py-1 rounded-md font-medium border border-gray-300 text-gray-700">QRIS</button>
                        <button type="button" data-metode="transfer" onclick="setMetode('transfer')" class="metode-btn px-3 py-1 rounded-md font-medium border border-gray-300 text-gray-700">Transfer</button>
                    </div>
                </div>

                <!-- Cart Items -->
                <div id="cartItems" class="divide-y divide-gray-100 max-h-[420px] overflow-y-auto px-5">
                    <p class="py-10 text-center text-xs text-gray-400">Klik barang di sebelah kanan untuk menambahkan ke keranjang.</p>
                </div>
            </div>

            <!-- Totals -->
            <div class="p-5 border-t border-gray-200 bg-gray-50/50 space-y-2 text-xs">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal (<span id="totalQty">0</span> item)</span>
                    <span id="subtotalText" class="tabular-nums">Rp0</span>
                </div>
                <div class="flex justify-between text-red-600">
                    <span>Diskon <span id="diskonNote" class="text-[11px] text-gray-400">(5% otomatis &gt; Rp100rb)</span></span>
                    <span id="diskonText" class="tabular-nums">-Rp0</span>
                </div>
                <div class="pt-2 border-t border-gray-200 flex justify-between items-center">
                    <span class="font-semibold text-sm text-gray-900">Total</span>
                    <span id="totalText" class="text-xl font-bold text-gray-900 tabular-nums">Rp0</span>
                </div>
            </div>
        </div>

        <!-- Right Product Catalog -->
        <div class="flex-1 p-5 flex flex-col justify-between overflow-y-auto">
            <div>
                <!-- Search -->
                <div class="relative mb-3">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" id="searchInput" oninput="filterProducts()" placeholder="Cari barang atau kode (B001)"
                        class="w-full bg-white border border-gray-300 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:border-[#C2410C]">
                </div>

                <!-- Category Pills -->
                <div class="flex flex-wrap gap-2 mb-4 text-xs">
                    <button type="button" onclick="setCategory('all', this)" class="cat-pill px-3.5 py-1.5 rounded-full font-medium bg-[#FEF08A] text-gray-900">Semua ({{ $barangs->count() }})</button>
                    @foreach($kategoris as $kat => $cnt)
                        <button type="button" onclick="setCategory('{{ $kat }}', this)" class="cat-pill px-3.5 py-1.5 rounded-full font-medium bg-white border border-gray-200 text-gray-700 hover:bg-gray-50">{{ $kat }} ({{ $cnt }})</button>
                    @endforeach
                    <button type="button" onclick="setCategory('menipis', this)" class="cat-pill px-3.5 py-1.5 rounded-full font-medium bg-white border border-gray-200 text-gray-700 hover:bg-gray-50">Stok Menipis ({{ $menipisCount }})</button>
                </div>

                <!-- Product Grid -->
                <div id="productGrid" class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3">
                    @foreach($barangs as $b)
                        @php $menipis = $b->isMenipis(); @endphp
                        <button type="button"
                            onclick="addToCart('{{ $b->kode }}', '{{ addslashes($b->nama) }}', {{ $b->harga_jual }}, {{ $b->stok }}, {{ $b->stok_minimum }})"
                            data-kode="{{ strtolower($b->kode) }}"
                            data-nama="{{ strtolower($b->nama) }}"
                            data-kategori="{{ $b->kategori }}"
                            data-menipis="{{ $menipis ? '1' : '0' }}"
                            class="product-card text-left bg-white rounded-xl p-4 border {{ $menipis ? 'border-red-400' : 'border-gray-200' }} hover:border-[#C2410C] transition">
                            <div class="text-xs font-semibold text-[#C2410C]">{{ $b->kode }}</div>
                            <div class="text-sm font-semibold text-gray-900 mt-0.5">{{ $b->nama }}</div>
                            <div class="text-base font-bold text-gray-900 mt-1 tabular-nums">Rp{{ number_format($b->harga_jual, 0, ',', '.') }}</div>
                            <div class="text-xs mt-1 {{ $menipis ? 'text-red-600 font-medium' : 'text-gray-500' }}">
                                Stok: {{ $b->stok }}{{ $menipis ? ' (Min ' . $b->stok_minimum . ')' : '' }}
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Bottom Actions -->
            <div class="pt-5 mt-5 flex items-center justify-end gap-3">
                <a href="{{ route('shift.index') }}" class="px-5 py-2.5 rounded-lg bg-[#FEF08A] hover:bg-yellow-300 text-gray-900 font-semibold text-sm transition">Tutup Shift</a>
                <button type="button" onclick="openPayModal()" id="payBtn" disabled
                    class="px-6 py-2.5 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] disabled:opacity-50 text-white font-semibold text-sm transition tabular-nums">
                    Bayar Rp0
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Pembayaran -->
    <div id="payModal" class="fixed inset-0 z-50 hidden bg-black/40 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-base font-semibold text-gray-900 mb-1">Konfirmasi Pembayaran</h3>
            <p class="text-xs text-gray-500 mb-4">Periksa total belanja dan nominal pembayaran.</p>

            <form action="{{ route('pos.store') }}" method="POST" id="posForm">
                @csrf
                <input type="hidden" name="kunci_idempoten" value="{{ $idempotencyKey }}">
                <input type="hidden" name="metode_bayar" id="formMetode" value="tunai">
                <div id="formItemsContainer"></div>

                <div class="bg-gray-50 rounded-lg p-3.5 space-y-1.5 text-xs mb-4">
                    <div class="flex justify-between"><span>Total Tagihan</span><strong id="modalTotal" class="text-sm text-gray-900">Rp0</strong></div>
                    <div class="flex justify-between"><span>Metode</span><strong id="modalMetodeLabel">TUNAI</strong></div>
                </div>

                @if(auth()->user()->peran === 'pemilik')
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Diskon Khusus Pemilik (Rp, opsional)</label>
                    <input type="number" name="diskon_manual" id="diskonManual" min="0" placeholder="Kosongkan untuk diskon otomatis 5%"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>
                @endif

                <div id="tunaiInputWrap" class="mb-4">
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nominal Tunai Diterima (Rp)</label>
                    <input type="number" name="nominal_bayar" id="nominalBayar" min="0" oninput="updateKembalian()"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm tabular-nums">
                    <div class="mt-2 flex justify-between text-xs">
                        <span class="text-gray-500">Kembalian</span>
                        <span id="kembalianText" class="font-bold text-green-700 tabular-nums">Rp0</span>
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closePayModal()" class="px-4 py-2 rounded-lg border border-gray-300 text-xs font-medium text-gray-700">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white text-xs font-semibold">Simpan & Cetak Struk</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let cart = {};
        let currentMetode = 'tunai';
        let currentCategory = 'all';

        const rp = (n) => 'Rp' + Number(n).toLocaleString('id-ID');

        function setMetode(m) {
            currentMetode = m;
            document.getElementById('formMetode').value = m;
            document.querySelectorAll('.metode-btn').forEach(btn => {
                if (btn.dataset.metode === m) {
                    btn.className = 'metode-btn px-3 py-1 rounded-md font-medium bg-[#FEF08A] text-gray-900';
                } else {
                    btn.className = 'metode-btn px-3 py-1 rounded-md font-medium border border-gray-300 text-gray-700';
                }
            });
        }

        function setCategory(cat, el) {
            currentCategory = cat;
            document.querySelectorAll('.cat-pill').forEach(p => {
                p.className = 'cat-pill px-3.5 py-1.5 rounded-full font-medium bg-white border border-gray-200 text-gray-700 hover:bg-gray-50';
            });
            el.className = 'cat-pill px-3.5 py-1.5 rounded-full font-medium bg-[#FEF08A] text-gray-900';
            filterProducts();
        }

        function filterProducts() {
            const q = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('.product-card').forEach(card => {
                const matchText = card.dataset.kode.includes(q) || card.dataset.nama.includes(q);
                const matchCat = currentCategory === 'all'
                    || (currentCategory === 'menipis' && card.dataset.menipis === '1')
                    || card.dataset.kategori === currentCategory;
                card.style.display = (matchText && matchCat) ? 'block' : 'none';
            });
        }

        function addToCart(kode, nama, harga, stok, minStok) {
            if (stok <= 0) { alert('Stok barang habis!'); return; }
            if (!cart[kode]) {
                cart[kode] = { kode, nama, harga, qty: 1, stok, minStok };
            } else if (cart[kode].qty < stok) {
                cart[kode].qty++;
            } else {
                alert('Stok tidak mencukupi!');
                return;
            }
            renderCart();
        }

        function updateQty(kode, delta) {
            if (!cart[kode]) return;
            const next = cart[kode].qty + delta;
            if (next <= 0) {
                delete cart[kode];
            } else if (next <= cart[kode].stok) {
                cart[kode].qty = next;
            }
            renderCart();
        }

        function calcTotals() {
            let subtotal = 0, qty = 0;
            Object.values(cart).forEach(item => {
                subtotal += item.harga * item.qty;
                qty += item.qty;
            });
            const diskon = subtotal > 100000 ? Math.round(subtotal * 0.05) : 0;
            const total = subtotal - diskon;
            return { subtotal, diskon, total, qty };
        }

        function renderCart() {
            const wrap = document.getElementById('cartItems');
            const items = Object.values(cart);
            if (items.length === 0) {
                wrap.innerHTML = '<p class="py-10 text-center text-xs text-gray-400">Klik barang di sebelah kanan untuk menambahkan ke keranjang.</p>';
            } else {
                wrap.innerHTML = items.map(item => `
                    <div class="py-3 flex items-center justify-between gap-2 text-xs">
                        <div>
                            <div class="font-semibold text-gray-900">${item.qty}x ${item.nama}</div>
                            <div class="text-gray-500 mt-0.5">${item.kode} · @ ${rp(item.harga)}</div>
                            ${item.stok < item.minStok ? `<div class="text-red-600 mt-0.5">Stok sisa ${item.stok} (min ${item.minStok})</div>` : ''}
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="updateQty('${item.kode}', -1)" class="w-6 h-6 rounded border border-gray-300 text-gray-600 hover:bg-gray-100">-</button>
                            <button type="button" onclick="updateQty('${item.kode}', 1)" class="w-6 h-6 rounded border border-gray-300 text-gray-600 hover:bg-gray-100">+</button>
                            <span class="font-semibold text-gray-900 tabular-nums w-20 text-right">${rp(item.harga * item.qty)}</span>
                        </div>
                    </div>
                `).join('');
            }

            const { subtotal, diskon, total, qty } = calcTotals();
            document.getElementById('totalQty').innerText = qty;
            document.getElementById('subtotalText').innerText = rp(subtotal);
            document.getElementById('diskonText').innerText = '-' + rp(diskon);
            document.getElementById('totalText').innerText = rp(total);

            const payBtn = document.getElementById('payBtn');
            payBtn.innerText = 'Bayar ' + rp(total);
            payBtn.disabled = items.length === 0;
        }

        function openPayModal() {
            const { total } = calcTotals();
            document.getElementById('modalTotal').innerText = rp(total);
            document.getElementById('modalMetodeLabel').innerText = currentMetode.toUpperCase();
            const container = document.getElementById('formItemsContainer');
            container.innerHTML = Object.values(cart).map((item, i) => `
                <input type="hidden" name="items[${i}][kode]" value="${item.kode}">
                <input type="hidden" name="items[${i}][qty]" value="${item.qty}">
            `).join('');

            const tunaiWrap = document.getElementById('tunaiInputWrap');
            const nominalInput = document.getElementById('nominalBayar');
            if (currentMetode === 'tunai') {
                tunaiWrap.style.display = 'block';
                nominalInput.value = total;
                nominalInput.min = total;
            } else {
                tunaiWrap.style.display = 'none';
                nominalInput.value = total;
            }
            updateKembalian();
            document.getElementById('payModal').classList.remove('hidden');
        }

        function closePayModal() {
            document.getElementById('payModal').classList.add('hidden');
        }

        function updateKembalian() {
            const { total } = calcTotals();
            const bayar = Number(document.getElementById('nominalBayar').value || 0);
            const kemb = Math.max(0, bayar - total);
            document.getElementById('kembalianText').innerText = rp(kemb);
        }
    </script>
</body>
</html>
