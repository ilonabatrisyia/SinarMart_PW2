@php
    $pengaturan = \App\Models\Pengaturan::current();
@endphp
@if($pengaturan->logo_path && file_exists(storage_path('app/public/' . $pengaturan->logo_path)))
    <img src="{{ asset('storage/' . $pengaturan->logo_path) }}" alt="{{ $pengaturan->nama_singkat }}" {{ $attributes->merge(['class' => 'h-9 w-9 rounded-lg object-contain']) }}>
@elseif(file_exists(public_path('images/logo.png')))
    <img src="{{ asset('images/logo.png') }}" alt="{{ $pengaturan->nama_singkat }}" {{ $attributes->merge(['class' => 'h-9 w-9 rounded-lg object-contain']) }}>
@else
    <div {{ $attributes->merge(['class' => 'h-9 w-9 rounded-lg bg-[#C2410C] text-white flex items-center justify-center font-bold text-sm tracking-tight shadow-sm']) }}>
        SM
    </div>
@endif
