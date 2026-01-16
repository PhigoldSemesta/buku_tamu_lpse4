@extends('layouts.app')

@section('title', 'Dashboard Intelligence PBJ')

@section('content')
<div class="space-y-6">
    {{-- Baris 1: Stat Card Utama --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-4 transition-all hover:shadow-md">
            <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Tamu</p>
                <p class="text-2xl font-black text-slate-800">{{ number_format($totalTamu, 0, ',', '.') }}</p>
            </div>
            
        </div>
        
        <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-4 transition-all hover:shadow-md">
            <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fas fa-briefcase"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Instansi (OPD/PT/CV)</p>
                <p class="text-2xl font-black text-slate-800">{{ number_format($totalInstansi, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-rose-100 shadow-sm flex items-center gap-4 transition-all hover:shadow-md relative overflow-hidden">
            <div class="absolute top-0 right-0 p-2">
                <span class="flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-rose-500"></span>
                </span>
            </div>
            <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fas fa-clock-rotate-left"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pelanggaran SLA</p>
                <p class="text-2xl font-black text-rose-600">{{ $jumlahTamuKritisSLA }} Tamu</p>
                <p class="text-[10px] font-bold text-rose-400 uppercase">Menunggu > 30 Menit</p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-4 transition-all hover:shadow-md">
            <div class="w-12 h-12 bg-amber-100 text-amber-500 rounded-2xl flex items-center justify-center text-xl">
                <i class="fas fa-crown"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Indeks Kepuasan</p>
                <p class="text-2xl font-black text-slate-800">{{ number_format($nilaiRatingTamu, 2) }}</p>
                <div class="flex gap-0.5 text-[10px] text-amber-400">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
            </div>
        </div>
    </div>

@endsection