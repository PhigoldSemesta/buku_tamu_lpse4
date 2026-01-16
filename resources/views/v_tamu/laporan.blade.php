@extends('layouts.app')

@section('title', 'Laporan Kunjungan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h3 class="text-3xl font-black text-slate-800 uppercase italic mt-4">
            Ekspor Laporan <span class="text-emerald-600">UKPBJ</span>
        </h3>
        <p class="text-slate-500 font-semibold italic text-sm">Pilih rentang tanggal dan format dokumen yang diinginkan.</p>
    </div>

    <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 p-10">
        {{-- Kita berikan ID 'reportForm' agar bisa dimanipulasi oleh JavaScript --}}
        <form id="reportForm" action="{{ route('tamu.cetak_pdf') }}" method="POST" target="_blank">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Tanggal Mulai --}}
                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">Tanggal Mulai</label>
                    <input type="date" name="tgl_mulai" id="tgl_mulai" required class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 outline-none font-semibold text-slate-700">
                </div>

                {{-- Tanggal Selesai --}}
                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest">Tanggal Selesai</label>
                    <input type="date" name="tgl_selesai" id="tgl_selesai" required class="w-full px-4 py-3 rounded-xl border-2 border-slate-100 focus:border-emerald-500 outline-none font-semibold text-slate-700">
                </div>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Tombol PDF --}}
                <button type="button" onclick="submitForm('pdf')" class="bg-rose-600 hover:bg-rose-700 text-white font-black py-4 rounded-2xl shadow-lg transition-all active:scale-95 uppercase tracking-widest text-sm flex items-center justify-center gap-2">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </button>

                {{-- Tombol Excel --}}
                <button type="button" onclick="submitForm('excel')" class="bg-emerald-600 hover:bg-emerald-700 text-white font-black py-4 rounded-2xl shadow-lg transition-all active:scale-95 uppercase tracking-widest text-sm flex items-center justify-center gap-2">
                    <i class="fas fa-file-excel"></i> Download Excel
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Script JavaScript untuk mengubah tujuan form --}}
<script>
    function submitForm(type) {
        const form = document.getElementById('reportForm');
        const tglMulai = document.getElementById('tgl_mulai').value;
        const tglSelesai = document.getElementById('tgl_selesai').value;

        // Validasi sederhana sebelum kirim
        if (!tglMulai || !tglSelesai) {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Silakan pilih rentang tanggal terlebih dahulu!',
                confirmButtonColor: '#059669'
            });
            return;
        }

        if (type === 'pdf') {
            form.action = "{{ route('tamu.cetak_pdf') }}";
        } else {
            form.action = "{{ route('tamu.cetak_excel') }}";
        }

        form.submit();
    }
</script>
@endsection