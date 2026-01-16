@extends('layouts.app')

@section('title', 'Registrasi Tamu')
@section('subtitle', 'Input Data Pengunjung Baru')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('tamu.index') }}" class="text-emerald-600 font-bold text-sm hover:text-emerald-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
        </a>
        <h3 class="text-3xl font-black text-slate-800 tracking-tighter uppercase italic mt-4">
            Registrasi <span class="text-emerald-600">Tamu Baru</span>
        </h3>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl shadow-md shadow-red-100">
            <div class="flex items-center mb-2">
                <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                <span class="text-red-800 font-black uppercase text-xs tracking-widest">Ada kesalahan input:</span>
            </div>
            <ul class="list-disc list-inside text-sm text-red-600 font-semibold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-100 border border-slate-200 p-8">
        <form action="{{ route('tamu.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 focus:outline-none transition-all font-semibold" placeholder="Masukkan nama...">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">Asal Instansi</label>
                    <input type="text" name="instansi" value="{{ old('instansi') }}" required class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 focus:outline-none transition-all font-semibold" placeholder="Nama instansi/perusahaan...">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">No. Handphone (Max 13 digit)</label>
                    <input type="text" name="hp" value="{{ old('hp') }}" required class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 focus:outline-none transition-all font-semibold" placeholder="0812...">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">Keterangan</label>
                    <select name="Keterangan" required class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 focus:outline-none transition-all font-semibold">
                        <option value="" disabled selected>Pilih Keterangan</option>
                        <option value="Penyedia" {{ old('Keterangan') == 'Penyedia' ? 'selected' : '' }}>Penyedia</option>
                        <option value="non-Penyedia" {{ old('Keterangan') == 'non-Penyedia' ? 'selected' : '' }}>Non-Penyedia</option>
                    </select>
                </div>

                <div class="md:col-span-2 space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">Keperluan Konsultasi</label>
                    <select name="Keperluan" required class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 focus:outline-none transition-all font-semibold">
                        <option value="" disabled selected>Pilih Keperluan</option>
                        @foreach(['Konsultasi SPSE/INAPROC', 'Konsultasi Aplikasi SIRUP', 'Konsultasi Aplikasi SIKAP', 'Verifikasi Aplikasi SIKAP', 'Konsultasi Aplikasi E-Katalog', 'Lainnya'] as $item)
                            <option value="{{ $item }}" {{ old('Keperluan') == $item ? 'selected' : '' }}>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">Bertemu Dengan</label>
                    <select name="Bertemu" required class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 focus:outline-none transition-all font-semibold">
                        <option value="" disabled selected>Pilih Orang</option>
                        @foreach(['Dede Kurniawan', 'Tolib Sutrisno ST', 'Lainnya'] as $orang)
                            <option value="{{ $orang }}" {{ old('Bertemu') == $orang ? 'selected' : '' }}>{{ $orang }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="md:col-span-2 space-y-3 mt-4 p-6 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200">
    <label class="block text-center text-xs font-black text-slate-500 uppercase tracking-wider">
        BERIKAN PENILAIAN LAYANAN KAMI ✨
    </label>
    
    <div class="flex justify-center gap-3 text-4xl text-slate-300" id="star-rating">
        <i class="fas fa-star cursor-pointer transition-all hover:scale-125" data-value="1"></i>
        <i class="fas fa-star cursor-pointer transition-all hover:scale-125" data-value="2"></i>
        <i class="fas fa-star cursor-pointer transition-all hover:scale-125" data-value="3"></i>
        <i class="fas fa-star cursor-pointer transition-all hover:scale-125" data-value="4"></i>
        <i class="fas fa-star cursor-pointer transition-all hover:scale-125" data-value="5"></i>
    </div>
    
    <input type="hidden" name="rating" id="rating_value" value="0" required>
    
    <p id="rating-label" class="text-center text-[10px] font-bold text-slate-400 italic">
        Silakan klik bintang untuk menilai
    </p>
</div>

<div id="feedback-container" class="mt-4 hidden animate-fade-in">
    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">Alasan / Catatan Layanan</label>
    <textarea 
        name="alasan_rating" 
        rows="3" 
        class="w-full mt-2 px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 focus:outline-none transition-all font-semibold" 
        placeholder="Beritahu kami apa yang bisa kami tingkatkan atau apa yang sudah memuaskan..."></textarea>
</div>

<script>
    const stars = document.querySelectorAll('#star-rating i');
    const ratingInput = document.getElementById('rating_value');
    const label = document.getElementById('rating-label');

    stars.forEach(star => {
        star.addEventListener('click', function() {
            const value = this.getAttribute('data-value');
            ratingInput.value = value; // Masukkan angka ke hidden input

            // Update Warna Bintang
            stars.forEach(s => {
                if (s.getAttribute('data-value') <= value) {
                    s.classList.remove('text-slate-300');
                    s.classList.add('text-amber-400'); // Warna kuning menyala
                } else {
                    s.classList.remove('text-amber-400');
                    s.classList.add('text-slate-300'); // Kembali abu-abu
                }
            });

            // Ganti label keterangan
            const feedback = ['Buruk', 'Cukup', 'Baik', 'Sangat Baik', 'Luar Biasa!'];
            label.innerText = `Anda memberikan rating: ${feedback[value-1]}`;
            label.classList.replace('text-slate-400', 'text-emerald-600');
        });
    });
    // Tambahkan baris ini di dalam event listener klik bintang yang tadi
const feedbackContainer = document.getElementById('feedback-container');
feedbackContainer.classList.remove('hidden'); // Tampilkan kotak pesan saat bintang diklik
</script>

            <button type="submit" class="w-full mt-8 bg-emerald-600 hover:bg-emerald-700 text-white font-black py-4 rounded-2xl shadow-lg shadow-emerald-100 transition-all active:scale-95 uppercase tracking-widest text-sm">
                Simpan Data Pengunjung <i class="fas fa-save ml-2"></i>
            </button>
        </form>
    </div>
</div>
@endsection