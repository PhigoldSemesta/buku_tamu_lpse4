@extends('layouts.app')

@section('title', 'Detail Tamu')
@section('subtitle', 'Informasi Lengkap Kunjungan')

@section('content')
<div class="max-w-3xl mx-auto px-4">
    {{-- Header & Navigasi --}}
    <div class="mb-8 flex justify-between items-end">
        <div>
            <a href="{{ route('tamu.index') }}" class="text-emerald-600 font-bold text-sm hover:text-emerald-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
            </a>
            <h3 class="text-3xl font-black text-slate-800 tracking-tighter uppercase italic mt-4">
                Detail <span class="text-emerald-600">Kunjungan</span>
            </h3>
        </div>
        
        <button onclick="window.print()" class="btn btn-ghost text-slate-400 hover:text-emerald-600 border-2 border-slate-100 rounded-xl px-4 py-2 transition-all">
            <i class="fas fa-print mr-2"></i> Cetak
        </button>
    </div>

    <div class="space-y-6">
        {{-- Card Utama: Profil & Kunjungan --}}
        <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-100 border border-slate-200 overflow-hidden">
            <div class="bg-emerald-600 p-6 text-white flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="bg-white/20 p-3 rounded-2xl backdrop-blur-sm">
                        <i class="fas fa-user text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest opacity-80">ID Tamu: #{{ $tamu->id }}</p>
                        <h4 class="text-xl font-bold">{{ $tamu->nama }}</h4>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xs font-bold uppercase tracking-widest opacity-80">Waktu Kedatangan</p>
                    <p class="font-semibold">{{ $tamu->created_at->format('d M Y, H:i') }} WIB</p>
                </div>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Asal Instansi</label>
                        <p class="text-lg font-bold text-slate-700">{{ $tamu->instansi }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">No. Handphone</label>
                        <p class="text-lg font-bold text-slate-700">{{ $tamu->hp }}</p>
                    </div>

                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Keterangan</label>
                        <div>
                            <span class="px-3 py-1 rounded-lg text-xs font-black uppercase tracking-wider {{ strtolower($tamu->Keterangan) == 'penyedia' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ $tamu->Keterangan }}
                            </span>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Bertemu Dengan</label>
                        <p class="text-lg font-bold text-emerald-600">{{ $tamu->Bertemu }}</p>
                    </div>

                    <div class="md:col-span-2 space-y-1 pt-4 border-t border-slate-50">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Keperluan Konsultasi</label>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <p class="text-slate-700 font-semibold italic">"{{ $tamu->Keperluan }}"</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section Baru: Card Rating & Alasan --}}
        <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-100 border border-slate-200 p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-star"></i>
                </div>
                <h4 class="text-xl font-black text-slate-800 uppercase tracking-tight">Kepuasan Pengunjung</h4>
            </div>

            @if($tamu->rating)
                <div class="flex flex-col gap-4">
                    {{-- Visualisasi Bintang --}}
                    <div class="flex items-center gap-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $tamu->rating ? 'text-amber-400' : 'text-slate-200' }} text-2xl"></i>
                        @endfor
                        <span class="ml-2 font-black text-slate-700 text-lg">({{ $tamu->rating }}/5)</span>
                    </div>

                    {{-- Alasan/Komentar --}}
                    <div class="bg-slate-50 rounded-2xl p-6 border-l-4 border-emerald-500">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Komentar/Alasan:</label>
                        <p class="text-slate-600 leading-relaxed italic">
                            "{{ $tamu->alasan ?? 'Tamu tidak memberikan alasan spesifik.' }}"
                        </p>
                    </div>
                </div>
            @else
                {{-- State Jika Belum Ada Rating --}}
                <div class="bg-slate-50 rounded-2xl p-8 text-center border border-dashed border-slate-200">
                    <i class="fas fa-comment-slash text-slate-300 text-3xl mb-3"></i>
                    <p class="text-slate-400 italic font-medium">Belum ada penilaian atau alasan yang diberikan untuk kunjungan ini.</p>
                </div>
            @endif
        </div>

        {{-- Footer System --}}
        <div class="bg-slate-100/50 rounded-2xl p-6 flex justify-center border border-slate-100">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic text-center">
                Sistem Buku Tamu Digital LPSE (UKPBJ) Karawang &copy; 2026
            </p>
        </div>
    </div>
</div>
@endsection