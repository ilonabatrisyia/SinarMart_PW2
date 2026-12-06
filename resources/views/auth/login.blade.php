@extends('layouts.guest')
@section('title', 'Masuk — Toko Sinar Mart')
@section('content')
@php $pengaturan = \App\Models\Pengaturan::current(); @endphp
<div class="w-full max-w-md bg-white border border-gray-200 rounded-xl shadow-sm p-7">
    <div class="flex items-center gap-3.5 pb-5 border-b border-gray-100">
        <x-store-logo class="h-10 w-10" />
        <div>
            <h1 class="text-lg font-semibold text-gray-900">{{ $pengaturan->nama_toko }}</h1>
            <p class="text-xs text-gray-500">Masuk ke aplikasi kasir & stok</p>
        </div>
    </div>

    @if($errors->any())
        <div class="mt-4 rounded-lg bg-red-50 border border-red-200 px-3.5 py-2.5 text-xs text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" class="mt-5 space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Username</label>
            <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus
                class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#C2410C]/20 focus:border-[#C2410C]">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Kata Sandi</label>
            <div class="relative">
                <input id="loginPassword" type="password" name="password" placeholder="Masukkan kata sandi" required
                    class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-[#C2410C]/20 focus:border-[#C2410C]">
                <button type="button" onclick="const i=document.getElementById('loginPassword');i.type=i.type==='password'?'text':'password';" class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </button>
            </div>
        </div>

        <button type="submit" class="w-full bg-[#C2410C] hover:bg-[#9A3412] text-white font-medium py-2.5 rounded-lg text-sm transition">
            Masuk
        </button>
    </form>

    <div class="mt-5 pt-4 border-t border-gray-100 text-center text-xs text-gray-500">
        Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-[#C2410C] hover:underline">Daftar akun</a>
    </div>
</div>
@endsection
