@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Header Section --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <nav class="flex mb-3" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <li>Sistem LPSE</li>
                    <li><i class="fas fa-chevron-right text-[8px] mx-1"></i></li>
                    <li class="text-emerald-600">Profil Pengguna</li>
                </ol>
            </nav>
            <h2 class="text-3xl font-black text-slate-800 tracking-tighter uppercase italic">
                Profil <span class="text-emerald-600 not-italic">Saya</span>
            </h2>
        </div>
        
        <a href="{{ route('dashboard') }}" class="group inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-slate-50 transition-all shadow-sm">
            <i class="fas fa-home mr-2 group-hover:scale-110 transition-transform text-emerald-500"></i> Dashboard
        </a>
    </div>

    {{-- Main Profile Card --}}
    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-200 overflow-hidden">
        {{-- Banner Background --}}
        <div class="h-40 bg-gradient-to-r from-emerald-600 to-teal-500 relative">
            <div class="absolute top-4 right-6">
                <span class="px-4 py-2 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-white text-[10px] font-black uppercase tracking-widest">
                    Status: Online
                </span>
            </div>
        </div>

        <div class="px-10 pb-10">
            {{-- Profile Photo --}}
            <div class="relative -mt-16 mb-8 flex flex-col md:flex-row md:items-end gap-6">
                <div class="relative inline-block">
                    {{-- LOGIKA FOTO DINAMIS: Menampilkan avatar jika ada, jika tidak pakai UI-Avatars --}}
                    <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=f0fdf4&color=059669&size=256&bold=true' }}" 
                         alt="Avatar" 
                         class="w-32 h-32 rounded-[2.5rem] border-8 border-white shadow-2xl bg-emerald-50 object-cover">
                    
                    <div class="absolute bottom-2 right-2 w-6 h-6 bg-emerald-500 border-4 border-white rounded-full"></div>
                </div>
                
                <div class="pb-2">
                    <h3 class="text-2xl font-black text-slate-800 uppercase italic leading-none mb-2">{{ $user->name }}</h3>
                    <p class="text-slate-500 font-bold flex items-center gap-2">
                        <i class="fas fa-envelope text-emerald-500"></i> {{ $user->email }}
                    </p>
                </div>
            </div>

            <hr class="border-slate-100 mb-8">

            {{-- Info Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Detail Box: Identitas --}}
                <div class="space-y-6">
                    <div class="flex items-start gap-4 p-5 rounded-3xl bg-slate-50 border border-slate-100">
                        <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-emerald-600 shadow-sm border border-slate-100 flex-shrink-0">
                            <i class="fas fa-id-badge text-xl"></i>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Role / Jabatan</label>
                            <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-emerald-600 text-white shadow-lg shadow-emerald-100">
                                {{ $user->role }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-5 rounded-3xl bg-slate-50 border border-slate-100">
                        <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-slate-400 shadow-sm border border-slate-100 flex-shrink-0">
                            <i class="fas fa-calendar-check text-xl"></i>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Terdaftar Sejak</label>
                            <p class="font-black text-slate-700 italic uppercase tracking-tight">
                                {{ $user->created_at->translatedFormat('d F Y') }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Detail Box: Keamanan & Aksi --}}
                <div class="space-y-6">
                    <div class="flex items-start gap-4 p-5 rounded-3xl bg-emerald-50 border border-emerald-100">
                        <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-emerald-600 shadow-sm border border-emerald-100 flex-shrink-0">
                            <i class="fas fa-shield-alt text-xl"></i>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-emerald-800/40 uppercase tracking-widest block mb-1">Keamanan Akun</label>
                            <p class="text-sm font-bold text-emerald-800 italic">Akun Anda dilindungi oleh sistem enkripsi standar LPSE.</p>
                        </div>
                    </div>

                    <div class="flex gap-3 pt-2">
                        {{-- Tombol Edit Profil mengarah ke route khusus edit_profile --}}
                        <a href="{{ route('users.edit_profile') }}" class="flex-1 text-center bg-amber-500 hover:bg-amber-600 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-lg shadow-amber-100">
                            <i class="fas fa-edit mr-2"></i> Edit Profil & Foto
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer Info --}}
    <p class="mt-8 text-center text-slate-400 text-[10px] font-bold uppercase tracking-[0.2em]">
        UKPBJ Kabupaten Karawang &bull; Versi Sistem 2.0
    </p>
</div>
@endsection