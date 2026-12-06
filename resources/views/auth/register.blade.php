@extends('layouts.guest')
@section('title', 'Daftar Akun — Toko Sinar Mart')
@section('content')
@php $pengaturan = \App\Models\Pengaturan::current(); @endphp
<div class="w-full max-w-md bg-white border border-gray-200 rounded-xl shadow-sm p-7">
    <div class="flex items-center gap-3.5 pb-5 border-b border-gray-100">
        <x-store-logo class="h-10 w-10" />
        <div>
            <h1 class="text-lg font-semibold text-gray-900">Daftar Akun</h1>
            <p class="text-xs text-gray-500">{{ $pengaturan->nama_toko }}</p>
        </div>
    </div>

    @if($errors->any())
        <div class="mt-4 rounded-lg bg-red-50 border border-red-200 px-3.5 py-2.5 text-xs text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST" class="mt-5 space-y-3.5">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan Nama" required
                class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm focus:outline-none focus:border-[#C2410C]">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Username</label>
            <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan Username" required
                class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm focus:outline-none focus:border-[#C2410C]">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Peran</label>
            <select name="peran" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm bg-white focus:outline-none focus:border-[#C2410C]">
                <option value="kasir" {{ old('peran') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                <option value="admin_gudang" {{ old('peran') === 'admin_gudang' ? 'selected' : '' }}>Admin Gudang</option>
                <option value="pemilik" {{ old('peran') === 'pemilik' ? 'selected' : '' }}>Pemilik</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Kata Sandi</label>
            <input type="password" name="password" placeholder="Minimal 8 karakter" required
                class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm focus:outline-none focus:border-[#C2410C]">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Ulangi Kata Sandi</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required
                class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm focus:outline-none focus:border-[#C2410C]">
        </div>

        <button type="submit" class="w-full bg-[#C2410C] hover:bg-[#9A3412] text-white font-medium py-2.5 rounded-lg text-sm transition mt-1">
            Daftarkan Akun
        </button>
    </form>

    <div class="mt-5 pt-4 border-t border-gray-100 text-center text-xs text-gray-500">
        Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-[#C2410C] hover:underline">Masuk</a>
    </div>
</div>
@endsection
