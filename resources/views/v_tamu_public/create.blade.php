@extends('layouts.public')

@section('content')
<div class="bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-emerald-400/20">
    <div class="p-8 md:p-10">
        {{-- Header Form --}}
        <div class="mb-8 text-center md:text-left">
            <h3 class="text-2xl font-black text-slate-800 tracking-tighter uppercase italic">
                Registrasi <span class="text-emerald-600">Tamu Baru</span>
            </h3>
            <p class="text-sm text-slate-400 font-bold mt-1">Silakan lengkapi data kunjungan Anda di LPSE Karawang.</p>
        </div>

        {{-- Error Handling --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-2xl shadow-md">
                <div class="flex items-center mb-1">
                    <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                    <span class="text-red-800 font-black uppercase text-[10px] tracking-widest">Kesalahan Input:</span>
                </div>
                <ul class="text-xs text-red-600 font-semibold list-none">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('public.tamu.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama Lengkap --}}
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required 
                        class="w-full px-6 py-3.5 rounded-full bg-slate-50 border-2 border-slate-100 focus:border-emerald-500 focus:bg-white focus:outline-none transition-all font-bold text-slate-700" 
                        placeholder="Masukkan nama lengkap...">
                </div>

                {{-- Asal Instansi --}}
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Asal Instansi</label>
                    <input type="text" name="instansi" value="{{ old('instansi') }}" required 
                        class="w-full px-6 py-3.5 rounded-full bg-slate-50 border-2 border-slate-100 focus:border-emerald-500 focus:bg-white focus:outline-none transition-all font-bold text-slate-700" 
                        placeholder="Nama instansi/perusahaan...">
                </div>

                {{-- No Handphone --}}
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">No. Handphone (Max 13 digit)</label>
                    <input type="text" name="hp" value="{{ old('hp') }}" required 
                        class="w-full px-6 py-3.5 rounded-full bg-slate-50 border-2 border-slate-100 focus:border-emerald-500 focus:bg-white focus:outline-none transition-all font-bold text-slate-700" 
                        placeholder="0812...">
                </div>

                {{-- Keterangan --}}
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Keterangan Tamu</label>
                    <select name="Keterangan" required 
                        class="w-full px-6 py-3.5 rounded-full bg-slate-50 border-2 border-slate-100 focus:border-emerald-500 focus:bg-white focus:outline-none transition-all font-bold text-slate-700 appearance-none cursor-pointer">
                        <option value="" disabled selected>Pilih Keterangan</option>
                        <option value="Penyedia" {{ old('Keterangan') == 'Penyedia' ? 'selected' : '' }}>Penyedia</option>
                        <option value="non-Penyedia" {{ old('Keterangan') == 'non-Penyedia' ? 'selected' : '' }}>Non-Penyedia</option>
                    </select>
                </div>

                {{-- Keperluan Konsultasi --}}
                <div class="md:col-span-2 space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Keperluan Konsultasi</label>
                    <select name="Keperluan" required 
                        class="w-full px-6 py-3.5 rounded-full bg-slate-50 border-2 border-slate-100 focus:border-emerald-500 focus:bg-white focus:outline-none transition-all font-bold text-slate-700 appearance-none cursor-pointer">
                        <option value="" disabled selected>Pilih Keperluan</option>
                        @foreach(['Konsultasi SPSE/INAPROC', 'Konsultasi Aplikasi SIRUP', 'Konsultasi Aplikasi SIKAP', 'Verifikasi Aplikasi SIKAP', 'Konsultasi Aplikasi E-Katalog', 'Lainnya'] as $item)
                            <option value="{{ $item }}" {{ old('Keperluan') == $item ? 'selected' : '' }}>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Bertemu Dengan --}}
                <div class="md:col-span-2 space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Bertemu Dengan</label>
                    <select name="Bertemu" required 
                        class="w-full px-6 py-3.5 rounded-full bg-slate-50 border-2 border-slate-100 focus:border-emerald-500 focus:bg-white focus:outline-none transition-all font-bold text-slate-700 appearance-none cursor-pointer">
                        <option value="" disabled selected>Pilih Personil</option>
                        @foreach(['Dede Kurniawan', 'Tolib Sutrisno ST', 'Lainnya'] as $orang)
                            <option value="{{ $orang }}" {{ old('Bertemu') == $orang ? 'selected' : '' }}>{{ $orang }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Rating Section --}}
            <div class="md:col-span-2 mt-8 p-6 bg-slate-50 rounded-[2rem] border-2 border-dashed border-slate-200">
                <label class="block text-center text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-4">
                    Berikan Penilaian Layanan Kami ✨
                </label>
                
                <div class="flex justify-center gap-4 text-4xl text-slate-300" id="star-rating">
                    @for($i=1; $i<=5; $i++)
                        <i class="fas fa-star cursor-pointer transition-all hover:scale-125" data-value="{{ $i }}"></i>
                    @endfor
                </div>
                
                <input type="hidden" name="rating" id="rating_value" value="{{ old('rating', 0) }}" required>
                
                <p id="rating-label" class="text-center text-[11px] font-extrabold text-slate-400 italic mt-3 transition-all">
                    Klik bintang untuk menilai
                </p>

                {{-- Feedback Container --}}
                <div id="feedback-container" class="mt-6 hidden border-t border-slate-200 pt-4">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Alasan / Catatan Layanan</label>
                    <textarea 
                        name="alasan_rating" 
                        rows="3" 
                        class="w-full mt-2 px-6 py-4 rounded-[1.5rem] border-2 border-slate-100 focus:border-emerald-500 focus:bg-white focus:outline-none transition-all font-bold text-slate-700" 
                        placeholder="Beritahu kami apa yang bisa kami tingkatkan atau apa yang sudah memuaskan...">{{ old('alasan_rating') }}</textarea>
                </div>
            </div>

            <button type="submit" class="w-full mt-8 bg-emerald-600 hover:bg-emerald-700 text-white font-black py-4 rounded-full shadow-xl shadow-emerald-200 transition-all active:scale-95 transform hover:-translate-y-1 uppercase tracking-widest text-sm">
                Simpan Data Pengunjung <i class="fas fa-save ml-2"></i>
            </button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('#star-rating i');
        const ratingInput = document.getElementById('rating_value');
        const label = document.getElementById('rating-label');
        const feedbackContainer = document.getElementById('feedback-container');

        function updateStars(value) {
            stars.forEach(s => {
                const starValue = parseInt(s.getAttribute('data-value'));
                if (starValue <= value) {
                    s.classList.remove('text-slate-300');
                    s.classList.add('text-amber-400');
                } else {
                    s.classList.remove('text-amber-400');
                    s.classList.add('text-slate-300');
                }
            });
        }

        stars.forEach(star => {
            star.addEventListener('click', function() {
                const value = parseInt(this.getAttribute('data-value'));
                ratingInput.value = value;

                // Update warna bintang
                updateStars(value);

                // Ganti label keterangan
                const feedbackTexts = ['Buruk', 'Cukup', 'Baik', 'Sangat Baik', 'Luar Biasa!'];
                label.innerText = `Anda memberikan rating: ${feedbackTexts[value-1]}`;
                
                // Ubah warna label menjadi hijau emerald
                label.classList.remove('text-slate-400');
                label.classList.add('text-emerald-600');

                // Tampilkan textarea feedback
                feedbackContainer.classList.remove('hidden');
            });
        });

        // Cek jika ada nilai lama (saat validasi error)
        if (ratingInput.value > 0) {
            updateStars(parseInt(ratingInput.value));
            feedbackContainer.classList.remove('hidden');
        }
    });
</script>
@endsection