@extends('layouts.app')

@section('title', 'Edit Data Tamu')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('tamu.index') }}" class="text-emerald-600 font-bold text-sm hover:text-emerald-700">
            <i class="fas fa-arrow-left mr-2"></i> Batal
        </a>
        <h3 class="text-3xl font-black text-slate-800 tracking-tighter uppercase italic mt-4">
            Edit Data <span class="text-emerald-600">Pengunjung</span>
        </h3>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl shadow-md shadow-red-100">
            <ul class="list-disc list-inside text-sm text-red-600 font-semibold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 p-8">
        <form action="{{ route('tamu.update', $tamu->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama', $tamu->nama) }}" required class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 outline-none font-semibold transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">Asal Instansi</label>
                    <input type="text" name="instansi" value="{{ old('instansi', $tamu->instansi) }}" required class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 outline-none font-semibold transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">No. Handphone</label>
                    <input type="text" name="hp" value="{{ old('hp', $tamu->hp) }}" required class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 outline-none font-semibold transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">Keterangan</label>
                    <select name="Keterangan" required class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 outline-none font-semibold transition-all">
                        <option value="Penyedia" {{ old('Keterangan', $tamu->Keterangan) == 'Penyedia' ? 'selected' : '' }}>Penyedia</option>
                        <option value="non-Penyedia" {{ old('Keterangan', $tamu->Keterangan) == 'non-Penyedia' ? 'selected' : '' }}>Non-Penyedia</option>
                    </select>
                </div>

                <div class="md:col-span-2 space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">Keperluan Konsultasi</label>
                    <select name="Keperluan" required class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 outline-none font-semibold transition-all">
                        @foreach(['Konsultasi SPSE/INAPROC', 'Konsultasi Aplikasi SIRUP', 'Konsultasi Aplikasi SIKAP', 'Verifikasi Aplikasi SIKAP', 'Konsultasi Aplikasi E-Katalog', 'Lainnya'] as $item)
                            <option value="{{ $item }}" {{ old('Keperluan', $tamu->Keperluan) == $item ? 'selected' : '' }}>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">Bertemu Dengan</label>
                    <select name="Bertemu" required class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 outline-none font-semibold transition-all">
                        @foreach(['Dede Kurniawan', 'Tolib Sutrisno ST', 'Lainnya'] as $orang)
                            <option value="{{ $orang }}" {{ old('Bertemu', $tamu->Bertemu) == $orang ? 'selected' : '' }}>{{ $orang }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <button type="submit" class="w-full mt-8 bg-emerald-600 hover:bg-emerald-700 text-white font-black py-4 rounded-2xl shadow-lg transition-all active:scale-95 uppercase tracking-widest text-sm">
                Perbarui Data <i class="fas fa-sync-alt ml-2"></i>
            </button>
        </form>
    </div>
</div>
@endsection