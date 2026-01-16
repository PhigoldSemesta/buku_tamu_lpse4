@extends('layouts.public')

@section('content')
<div class="relative bg-white rounded-[2.5rem] shadow-2xl p-10 text-center border border-emerald-400/20 overflow-hidden">
    
    {{-- Elemen Dekoratif Animasi di Background --}}
    <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-50 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-emerald-50 rounded-full blur-3xl"></div>

    {{-- Icon Centang dengan Animasi Ring Mewah --}}
    <div class="relative flex items-center justify-center mx-auto mb-8">
        {{-- Efek Lingkaran Berdenyut --}}
        <div class="absolute w-24 h-24 bg-emerald-100 rounded-full animate-ping opacity-20"></div>
        <div class="absolute w-28 h-28 border-2 border-emerald-100 rounded-full animate-pulse"></div>
        
        {{-- Box Centang Utama --}}
        <div class="relative w-20 h-20 bg-gradient-to-br from-emerald-500 to-emerald-700 text-white rounded-full flex items-center justify-center shadow-xl transform transition-transform hover:scale-110 duration-500">
            <i class="fas fa-check text-4xl animate-[wiggle_1s_ease-in-out_infinite]"></i>
        </div>
    </div>

    {{-- Teks Ucapan Tanpa Span --}}
    <div class="space-y-3 relative z-10">
        <h2 class="text-3xl font-black text-slate-800 uppercase italic tracking-tighter leading-none">
            Data <span class="text-emerald-600">Terkirim!</span>
        </h2>
        <div class="flex justify-center gap-1">
            <div class="w-8 h-1 bg-emerald-500 rounded-full"></div>
            <div class="w-2 h-1 bg-emerald-200 rounded-full"></div>
        </div>
        <p class="text-slate-400 font-bold text-sm px-4 leading-relaxed max-w-sm mx-auto">
            Terima kasih telah berkunjung ke LPSE Kabupaten Karawang. Data Anda telah aman tersimpan dalam sistem kami.
        </p>
    </div>
    
    {{-- Tombol Utama --}}
    <div class="mt-10 relative z-10">
        <a href="{{ route('public.tamu.create') }}" 
           class="group relative inline-flex items-center justify-center px-10 py-4 font-black text-white uppercase tracking-widest text-xs transition-all duration-300 bg-emerald-600 rounded-full hover:bg-emerald-700 active:scale-95 shadow-[0_10px_20px_-10px_rgba(16,185,129,0.5)]">
            <i class="fas fa-redo mr-3 group-hover:rotate-180 transition-transform duration-500"></i>
            Input Tamu Lain
        </a>
    </div>

    {{-- Footer Identitas --}}
    <div class="mt-12 pt-6 border-t border-slate-50">
        <p class="text-[10px] text-slate-300 font-black uppercase tracking-[0.3em]">
            Digital Guest System &bull; LPSE Karawang
        </p>
    </div>
</div>

<style>
    /* Animasi Kustom Wiggly untuk Icon Centang */
    @keyframes wiggle {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* Memastikan Background Body Tetap Emerald Gelap/Mewah */
    body {
        background: radial-gradient(circle at center, #065f46 0%, #064e3b 100%) !important;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endsection