@php
    $user = auth()->user();
    $pengaturan = \App\Models\Pengaturan::current();
    $menipisCount = \App\Models\Barang::where('aktif', true)->whereColumn('stok', '<', 'stok_minimum')->count();
    $pendingPenerimaan = \App\Models\Penerimaan::where('status_verifikasi', 'menunggu')->count();
    $duplikatCount = \App\Models\Transaksi::where('status', 'diduga_duplikat')->count();
    $pendingRetur = \App\Models\Retur::where('status', 'menunggu')->count();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ $pengaturan->nama_toko }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="bg-[#F9FAFB] text-gray-900 min-h-screen flex flex-col lg:flex-row">
    <!-- Mobile Header -->
    <header class="lg:hidden bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between sticky top-0 z-30">
        <div class="flex items-center gap-2.5">
            <x-store-logo />
            <span class="font-semibold text-gray-900">{{ $pengaturan->nama_singkat }}</span>
        </div>
        <button type="button" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="p-2 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </header>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-60 bg-white border-r border-gray-200 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200">
        <div>
            <!-- Brand / Top-Left Logo (Dapat diubah di Pengaturan) -->
            <div class="px-5 py-5 flex items-center justify-between">
                <a href="{{ $user->peran === 'pemasok' ? route('portal.pemasok') : route('dashboard') }}" class="flex items-center gap-3 group">
                    <x-store-logo />
                    <span class="font-semibold text-base text-gray-900 tracking-tight">{{ $pengaturan->nama_singkat }}</span>
                </a>
                @if($user->peran === 'pemilik')
                    <a href="{{ route('pengguna.index') }}#pengaturan-logo" title="Ubah Logo" class="text-xs text-gray-400 hover:text-[#C2410C] p-1 rounded">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </a>
                @endif
            </div>

            <!-- Navigation -->
            <nav class="px-3 space-y-1 text-sm">
                @if($user->peran !== 'pemasok')
                    <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-[#FEF08A] text-gray-900 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            @if($user->peran === 'admin_gudang') Dashboard Gudang
                            @elseif($user->peran === 'kasir') Dashboard Kasir
                            @else Dashboard
                            @endif
                        </span>
                    </a>
                @endif

                @if(in_array($user->peran, ['pemilik', 'admin_gudang']))
                    <a href="{{ route('barang.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('barang.*') ? 'bg-[#FEF08A] text-gray-900 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            {{ $user->peran === 'admin_gudang' ? 'Kelola Barang' : 'Data Barang' }}
                        </span>
                        @if($menipisCount > 0)
                            <span class="text-xs font-semibold text-red-600">{{ $menipisCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('penerimaan.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('penerimaan.*') ? 'bg-[#FEF08A] text-gray-900 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                            Penerimaan
                        </span>
                        @if($pendingPenerimaan > 0)
                            <span class="text-xs font-semibold text-red-600">{{ $pendingPenerimaan }}</span>
                        @endif
                    </a>
                @endif

                @if($user->peran === 'kasir')
                    <a href="{{ route('pos.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('pos.*') ? 'bg-[#FEF08A] text-gray-900 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            Layar Kasir (POS)
                        </span>
                    </a>
                @endif

                @if(in_array($user->peran, ['pemilik', 'kasir']))
                    <a href="{{ route('transaksi.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('transaksi.*') ? 'bg-[#FEF08A] text-gray-900 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            {{ $user->peran === 'kasir' ? 'Status Transaksi' : 'Transaksi' }}
                        </span>
                        @if($duplikatCount > 0)
                            <span class="text-xs font-semibold text-red-600">{{ $duplikatCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('retur.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('retur.*') ? 'bg-[#FEF08A] text-gray-900 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                            Retur Barang
                        </span>
                        @if($pendingRetur > 0 && $user->peran === 'pemilik')
                            <span class="text-xs font-semibold text-red-600">{{ $pendingRetur }}</span>
                        @endif
                    </a>

                    <a href="{{ route('shift.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('shift.*') ? 'bg-[#FEF08A] text-gray-900 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $user->peran === 'kasir' ? 'Tutup Shift' : 'Laporan Shift' }}
                        </span>
                    </a>
                @endif

                @if(in_array($user->peran, ['pemilik', 'admin_gudang']))
                    <a href="{{ route('pemasok.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('pemasok.*') ? 'bg-[#FEF08A] text-gray-900 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            Pemasok
                        </span>
                    </a>
                @endif

                @if($user->peran === 'pemasok')
                    <a href="{{ route('portal.pemasok') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('portal.pemasok*') ? 'bg-[#FEF08A] text-gray-900 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                            Portal Pemasok
                        </span>
                    </a>
                @endif

                @if($user->peran === 'pemilik')
                    <a href="{{ route('laporan.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('laporan.*') ? 'bg-[#FEF08A] text-gray-900 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Laporan
                        </span>
                    </a>

                    <a href="{{ route('pengguna.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('pengguna.*') ? 'bg-[#FEF08A] text-gray-900 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            Pengguna & Logo
                        </span>
                    </a>

                    <div class="pt-3 mt-3 border-t border-gray-200">
                        <a href="{{ route('pos.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-[#C2410C] font-medium hover:bg-orange-50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Buka Kasir (POS)
                        </a>
                    </div>
                @endif
            </nav>
        </div>

        <!-- Bottom User Card -->
        <div class="p-4 border-t border-gray-200 flex items-center justify-between">
            <div>
                <div class="text-sm font-semibold text-gray-900">{{ $user->nama }}</div>
                <div class="text-xs text-gray-500">{{ $user->labelPeran() }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Keluar" class="p-2 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-5 lg:p-8 max-w-7xl w-full mx-auto">
        @if(session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif
        @if(session('warning'))
            <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                {{ session('warning') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
