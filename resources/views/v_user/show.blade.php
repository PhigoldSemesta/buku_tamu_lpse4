@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Navigasi Kembali --}}
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="group inline-flex items-center text-slate-500 hover:text-emerald-600 font-black text-xs uppercase tracking-widest transition-all">
            <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> 
            Kembali ke Daftar
        </a>
    </div>

    <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-100 border border-slate-200 overflow-hidden">
        {{-- Header Kartu --}}
        <div class="h-32 bg-emerald-600 relative">
            <div class="absolute -bottom-12 left-10">
                <div class="w-24 h-24 rounded-3xl bg-white p-2 shadow-lg">
                    {{-- Foto Profil User (Mengganti Ikon Sebelumnya) --}}
                    <div class="w-full h-full rounded-2xl bg-emerald-100 overflow-hidden flex items-center justify-center">
                        <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=f0fdf4&color=059669&bold=true' }}" 
                             class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-16 p-10">
            <div class="flex flex-col md:flex-row justify-between items-start gap-6 mb-10">
                <div class="space-y-1">
                    <h3 class="text-3xl font-black text-slate-800 tracking-tighter uppercase italic">
                        {{ $user->name }}
                    </h3>
                    <div class="flex items-center gap-2">
                        <span class="h-1.5 w-8 bg-emerald-500 rounded-full"></span>
                        <p class="text-slate-500 text-sm font-bold uppercase tracking-tight">Informasi Detail Akun</p>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <a href="{{ route('users.edit', $user->id) }}" class="bg-amber-100 text-amber-700 hover:bg-amber-500 hover:text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest transition-all border border-amber-200 shadow-sm">
                        <i class="fas fa-edit mr-2"></i> Edit Akun
                    </a>
                </div>
            </div>

            {{-- Grid Informasi --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Email --}}
                <div class="p-6 rounded-[1.5rem] bg-slate-50 border border-slate-100">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Alamat Email</label>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-slate-400 shadow-sm border border-slate-100">
                            <i class="fas fa-envelope text-sm"></i>
                        </div>
                        <span class="font-bold text-slate-700">{{ $user->email }}</span>
                    </div>
                </div>

                {{-- Role --}}
                <div class="p-6 rounded-[1.5rem] bg-slate-50 border border-slate-100">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Role / Hak Akses</label>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-emerald-500 shadow-sm border border-slate-100">
                            <i class="fas fa-key text-sm"></i>
                        </div>
                        <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider {{ $user->role === 'administrator' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ $user->role }}
                        </span>
                    </div>
                </div>

                {{-- Tanggal Dibuat --}}
                <div class="p-6 rounded-[1.5rem] bg-slate-50 border border-slate-100">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Terdaftar Sejak</label>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-slate-400 shadow-sm border border-slate-100">
                            <i class="fas fa-calendar-alt text-sm"></i>
                        </div>
                        <span class="font-bold text-slate-700 italic">{{ $user->created_at->translatedFormat('d F Y') }}</span>
                    </div>
                </div>

                {{-- Update Terakhir --}}
                <div class="p-6 rounded-[1.5rem] bg-slate-50 border border-slate-100">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Pembaruan Terakhir</label>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-slate-400 shadow-sm border border-slate-100">
                            <i class="fas fa-history text-sm"></i>
                        </div>
                        <span class="font-bold text-slate-700">{{ $user->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection