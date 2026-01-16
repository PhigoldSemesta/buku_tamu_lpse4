@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('users.profile') }}" class="group inline-flex items-center text-slate-500 hover:text-emerald-600 font-black text-xs uppercase tracking-widest transition-all">
            <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Profil
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-200 overflow-hidden">
        <div class="p-10">
            <h3 class="text-2xl font-black text-slate-800 uppercase italic mb-6">Edit <span class="text-emerald-600">Informasi Profil</span></h3>

            <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data" id="profileForm" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Area Upload dan Atur Posisi --}}
                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100">
                    <div class="flex flex-col items-center gap-6">
                        
                        {{-- Container Editor (Muncul saat pilih foto) --}}
                        <div id="cropper-wrapper" class="hidden w-full overflow-hidden rounded-2xl border-2 border-emerald-500 bg-black shadow-inner" style="max-height: 400px;">
                            <img id="image-to-crop" class="block max-w-full">
                        </div>

                        {{-- Preview Hasil Akhir --}}
                        <div class="relative group" id="preview-wrapper">
                            <div class="w-32 h-32 rounded-2xl overflow-hidden border-4 border-white shadow-md">
                                <img id="preview-img" 
                                     src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=f0fdf4&color=059669&bold=true' }}" 
                                     class="w-full h-full object-cover">
                            </div>
                            <div class="absolute -bottom-2 -right-2 bg-emerald-500 text-white w-8 h-8 rounded-full flex items-center justify-center border-4 border-white">
                                <i class="fas fa-camera text-[10px]"></i>
                            </div>
                        </div>

                        <div class="flex-1 w-full text-center">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Pilih Foto & Atur Posisi</label>
                            <input type="file" id="avatar-input" accept="image/*"
                                   class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-emerald-100 file:text-emerald-700 hover:file:bg-emerald-200 cursor-pointer transition-all">
                            <p id="crop-instruction" class="hidden text-[10px] text-emerald-600 mt-2 italic font-bold animate-pulse">
                                <i class="fas fa-arrows-alt mr-1"></i> Geser dan atur posisi wajah di dalam kotak
                            </p>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="cropped_avatar" id="cropped_avatar">

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-4">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-6 py-4 rounded-2xl bg-slate-50 border border-slate-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all font-bold text-slate-700">
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-4">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-6 py-4 rounded-2xl bg-slate-50 border border-slate-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all font-bold text-slate-700">
                </div>

                {{-- Password Opsional --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm font-bold p-6 rounded-3xl bg-amber-50 border border-amber-100">
                    <div class="md:col-span-2 text-[10px] font-black uppercase tracking-widest text-amber-600 mb-2">Ganti Password (Kosongkan jika tidak ingin diubah)</div>
                    <input type="password" name="password" placeholder="Password Baru" class="w-full px-6 py-4 rounded-2xl bg-white border border-amber-200 focus:border-amber-500 transition-all">
                    <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" class="w-full px-6 py-4 rounded-2xl bg-white border border-amber-200 focus:border-amber-500 transition-all">
                </div>

                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-black uppercase tracking-widest py-4 rounded-2xl shadow-lg transition-all transform hover:-translate-y-1">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>

@endsection