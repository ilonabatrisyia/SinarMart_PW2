@extends('layouts.app')
@section('title', 'Data Barang & Stok')
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-900">Data Barang & Stok</h1>
        <p class="text-xs text-gray-500 mt-0.5">{{ $aktifCount }} barang aktif · {{ $menipisCount }} stok menipis</p>
    </div>
    <button type="button" onclick="resetForm()" class="bg-[#C2410C] hover:bg-[#9A3412] text-white font-medium rounded-lg px-4 py-2 text-xs transition">Tambah Barang</button>
</div>

<!-- Form Input Barang -->
<div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
    <h2 id="formTitle" class="text-sm font-semibold text-gray-900 mb-4">Input / Ubah Barang</h2>
    <form id="barangForm" action="{{ route('barang.store') }}" method="POST" onsubmit="return cekHargaForm()">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 text-xs">
            <div class="md:col-span-3">
                <label class="block font-semibold text-gray-700 mb-1">Kode</label>
                <input type="text" name="kode" id="fKode" value="{{ old('kode', $nextKode) }}" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-6">
                <label class="block font-semibold text-gray-700 mb-1">Nama Barang</label>
                <input type="text" name="nama" id="fNama" value="{{ old('nama') }}" placeholder="Contoh: Kopi Kapal Api 165 g" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-3">
                <label class="block font-semibold text-gray-700 mb-1">Kategori</label>
                <select name="kategori" id="fKategori" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white">
                    <option value="Sembako">Sembako</option>
                    <option value="Minuman">Minuman</option>
                    <option value="Makanan Ringan">Makanan Ringan</option>
                    <option value="Perlengkapan Mandi">Perlengkapan Mandi</option>
                    <option value="Kebutuhan Rumah Tangga">Kebutuhan Rumah Tangga</option>
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="block font-semibold text-gray-700 mb-1">Harga Beli (Rp)</label>
                <input type="number" name="harga_beli" id="fBeli" value="{{ old('harga_beli', 14000) }}" min="0" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm tabular-nums">
            </div>
            <div class="md:col-span-3">
                <label class="block font-semibold text-gray-700 mb-1">Harga Jual (Rp)</label>
                <input type="number" name="harga_jual" id="fJual" value="{{ old('harga_jual', 16000) }}" min="0" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm tabular-nums">
            </div>
            <div class="md:col-span-3">
                <label class="block font-semibold text-gray-700 mb-1">Stok</label>
                <input type="number" name="stok" id="fStok" value="{{ old('stok', 20) }}" min="0" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm tabular-nums">
            </div>
            <div class="md:col-span-3">
                <label class="block font-semibold text-gray-700 mb-1">Stok Minimum</label>
                <input type="number" name="stok_minimum" id="fMin" value="{{ old('stok_minimum', 10) }}" min="0" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm tabular-nums">
            </div>
        </div>
        <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <span class="text-xs text-gray-500">Harga jual &lt; harga beli butuh izin Pemilik. Barang tidak dihapus, hanya dinonaktifkan.</span>
            <div class="flex gap-2">
                <button type="button" id="cancelEditBtn" onclick="resetForm()" class="hidden px-4 py-2 rounded-lg border border-gray-300 text-xs font-medium text-gray-700">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white text-xs font-semibold">Simpan</button>
            </div>
        </div>
    </form>
</div>

<!-- Tabel Barang -->
<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200 text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-left font-medium">Kode</th>
                    <th class="px-4 py-3 text-left font-medium">Barang</th>
                    <th class="px-4 py-3 text-right font-medium">Beli</th>
                    <th class="px-4 py-3 text-right font-medium">Jual</th>
                    <th class="px-4 py-3 text-right font-medium">Stok / Min</th>
                    <th class="px-4 py-3 text-left font-medium">Status</th>
                    <th class="px-4 py-3 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($barangs as $b)
                <tr class="{{ !$b->aktif ? 'bg-gray-50 opacity-60' : ($b->isMenipis() ? 'bg-red-50/40' : '') }}">
                    <td class="px-4 py-3 font-semibold text-gray-800">{{ $b->kode }}</td>
                    <td class="px-4 py-3 text-gray-900 font-medium">{{ $b->nama }}</td>
                    <td class="px-4 py-3 text-right tabular-nums">Rp{{ number_format($b->harga_beli, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right tabular-nums">Rp{{ number_format($b->harga_jual, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right tabular-nums {{ $b->isMenipis() ? 'text-red-600 font-semibold' : '' }}">{{ $b->stok }} / {{ $b->stok_minimum }}</td>
                    <td class="px-4 py-3">
                        @if(!$b->aktif)
                            <span class="text-gray-500 font-medium">Nonaktif</span>
                        @elseif($b->isMenipis())
                            <span class="text-red-600 font-semibold">Menipis</span>
                        @else
                            <span class="text-green-700 font-semibold">Aktif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex gap-1.5">
                            <button type="button"
                                onclick="editBarang('{{ $b->kode }}', '{{ addslashes($b->nama) }}', '{{ $b->kategori }}', {{ $b->harga_beli }}, {{ $b->harga_jual }}, {{ $b->stok }}, {{ $b->stok_minimum }})"
                                class="px-3 py-1 rounded-md border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 font-medium">Ubah</button>
                            <form action="{{ route('barang.toggle', $b->kode) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="px-3 py-1 rounded-md border border-gray-300 bg-white hover:bg-gray-50 {{ $b->aktif ? 'text-red-600' : 'text-green-700' }} font-medium">
                                    {{ $b->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Ubah Barang -->
<div id="editModal" class="fixed inset-0 z-50 hidden bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-xl">
        <h3 class="text-base font-semibold text-gray-900 mb-1" id="editModalTitle">Ubah Barang</h3>
        <p class="text-xs text-gray-500 mb-4">Perubahan harga jual otomatis tercatat di Jejak Perubahan.</p>

        <form id="editModalForm" method="POST" onsubmit="return cekHargaModal()" class="space-y-3.5 text-xs">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="sm:col-span-2">
                    <label class="block font-semibold text-gray-700 mb-1">Nama Barang</label>
                    <input type="text" name="nama" id="mNama" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Kategori</label>
                    <select name="kategori" id="mKategori" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white">
                        <option value="Sembako">Sembako</option>
                        <option value="Minuman">Minuman</option>
                        <option value="Makanan Ringan">Makanan Ringan</option>
                        <option value="Perlengkapan Mandi">Perlengkapan Mandi</option>
                        <option value="Kebutuhan Rumah Tangga">Kebutuhan Rumah Tangga</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" id="mBeli" min="0" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" id="mJual" min="0" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Stok</label>
                    <input type="number" name="stok" id="mStok" min="0" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Stok Minimum</label>
                    <input type="number" name="stok_minimum" id="mMin" min="0" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-semibold text-gray-700 mb-1">Alasan Perubahan (opsional)</label>
                    <input type="text" name="alasan" placeholder="Contoh: Penyesuaian harga pemasok" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>
                @if(auth()->user()->peran === 'pemilik')
                <div class="sm:col-span-2">
                    <label class="flex items-center gap-2 text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 cursor-pointer">
                        <input type="checkbox" id="mOtorisasi" class="rounded border-gray-300">
                        <span>Otorisasi khusus Pemilik (izinkan harga jual &lt; harga beli)</span>
                    </label>
                </div>
                @endif
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="px-4 py-2 rounded-lg border border-gray-300 text-xs font-medium text-gray-700">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white text-xs font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editBarang(kode, nama, kategori, beli, jual, stok, min) {
        document.getElementById('editModalTitle').innerText = 'Ubah Barang: ' + kode;
        document.getElementById('editModalForm').action = '/barang/' + kode;
        document.getElementById('mNama').value = nama;
        document.getElementById('mKategori').value = kategori;
        document.getElementById('mBeli').value = beli;
        document.getElementById('mJual').value = jual;
        document.getElementById('mStok').value = stok;
        document.getElementById('mMin').value = min;
        if (document.getElementById('mOtorisasi')) {
            document.getElementById('mOtorisasi').checked = false;
        }
        document.getElementById('editModal').classList.remove('hidden');
    }

    function cekHargaModal() {
        const beli = Number(document.getElementById('mBeli').value || 0);
        const jual = Number(document.getElementById('mJual').value || 0);
        const otorisasi = document.getElementById('mOtorisasi');

        if (jual < beli && (!otorisasi || !otorisasi.checked)) {
            alert('Ditolak! Harga jual tidak boleh lebih rendah dari harga beli tanpa otorisasi khusus Pemilik.');
            return false;
        }
        return true;
    }

    function cekHargaForm() {
        const beli = Number(document.getElementById('fBeli').value || 0);
        const jual = Number(document.getElementById('fJual').value || 0);
        if (jual < beli) {
            alert('Ditolak! Harga jual tidak boleh lebih rendah dari harga beli tanpa otorisasi khusus Pemilik.');
            return false;
        }
        return true;
    }

    function resetForm() {
        document.getElementById('formTitle').innerText = 'Input / Ubah Barang';
        document.getElementById('barangForm').action = '{{ route('barang.store') }}';
        document.getElementById('formMethod').value = 'POST';
        const fKode = document.getElementById('fKode');
        fKode.value = '{{ $nextKode }}';
        fKode.readOnly = false;
        document.getElementById('fNama').value = '';
    }
</script>
@endsection