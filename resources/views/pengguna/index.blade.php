@extends('layouts.app')
@section('title', 'Pengguna & Pengaturan Logo')
@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-gray-900">Pengguna & Pengaturan Toko</h1>
    <p class="text-xs text-gray-500 mt-0.5">Kelola akun pengguna serta ubah logo kiri atas dan identitas toko</p>
</div>

<!-- Pengaturan Logo Kiri Atas -->
<div id="pengaturan-logo" class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
    <h2 class="text-sm font-semibold text-gray-900 mb-4">Pengaturan Toko & Logo Kiri Atas</h2>
    <form action="{{ route('pengaturan.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start text-xs">
        @csrf
        <div class="md:col-span-3 flex flex-col items-center p-4 rounded-xl border border-dashed border-gray-300 bg-gray-50">
            <x-store-logo class="h-16 w-16 mb-2" />
            <span class="text-[11px] text-gray-500 text-center">Pratinjau logo kiri atas saat ini</span>
        </div>

        <div class="md:col-span-9 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Nama Toko Lengkap</label>
                <input type="text" name="nama_toko" value="{{ old('nama_toko', $pengaturan->nama_toko) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Nama Singkat (Sidebar)</label>
                <input type="text" name="nama_singkat" value="{{ old('nama_singkat', $pengaturan->nama_singkat) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block font-semibold text-gray-700 mb-1">Alamat Toko (Struk)</label>
                <input type="text" name="alamat_toko" value="{{ old('alamat_toko', $pengaturan->alamat_toko) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block font-semibold text-gray-700 mb-1">Upload Logo Baru (PNG/JPG/SVG/WEBP, maks 2MB)</label>
                <input type="file" name="logo" accept="image/*" class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-xs bg-white">
                @if($pengaturan->logo_path)
                    <label class="inline-flex items-center gap-1.5 mt-2 text-red-600 cursor-pointer">
                        <input type="checkbox" name="hapus_logo" value="1">
                        <span>Hapus logo kustom & kembali ke default</span>
                    </label>
                @endif
            </div>
            <div class="sm:col-span-2 flex justify-end">
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white font-semibold">Simpan Pengaturan & Logo</button>
            </div>
        </div>
    </form>
</div>

<!-- Tambah Pengguna -->
<div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
    <h2 class="text-sm font-semibold text-gray-900 mb-4">Tambah Pengguna Baru</h2>
    <form action="{{ route('pengguna.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3 text-xs items-end">
        @csrf
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Nama Lengkap</label>
            <input type="text" name="nama" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Username</label>
            <input type="text" name="username" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Peran</label>
            <select name="peran" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white">
                <option value="kasir">Kasir</option>
                <option value="admin_gudang">Admin Gudang</option>
                <option value="pemilik">Pemilik</option>
            </select>
        </div>
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Kata Sandi</label>
            <input type="password" name="password" minlength="8" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>
        <button type="submit" class="px-4 py-2.5 rounded-lg bg-[#C2410C] hover:bg-[#9A3412] text-white font-semibold">Tambah Akun</button>
    </form>
</div>

<!-- Daftar Pengguna -->
<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    <table class="w-full text-xs">
        <thead class="bg-gray-50 border-b border-gray-200 text-gray-500">
            <tr>
                <th class="px-4 py-3 text-left font-medium">Nama</th>
                <th class="px-4 py-3 text-left font-medium">Username</th>
                <th class="px-4 py-3 text-left font-medium">Peran</th>
                <th class="px-4 py-3 text-left font-medium">Status</th>
                <th class="px-4 py-3 text-right font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($penggunas as $p)
            <tr>
                <td class="px-4 py-3 font-semibold text-gray-900">{{ $p->nama }}</td>
                <td class="px-4 py-3 font-mono text-gray-600">{{ $p->username }}</td>
                <td class="px-4 py-3">{{ $p->labelPeran() }}</td>
                <td class="px-4 py-3">
                    <span class="{{ $p->aktif ? 'text-green-700' : 'text-red-600' }} font-semibold">{{ $p->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                </td>
                <td class="px-4 py-3 text-right">
                    @if($p->id !== auth()->id())
                    <form action="{{ route('pengguna.toggle', $p) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="px-3 py-1 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">{{ $p->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
