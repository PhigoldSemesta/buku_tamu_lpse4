@extends('layouts.app')

@section('title', 'Daftar Tamu')
@section('subtitle', 'Layanan Pengadaan Secara Elektronik Kabupaten Karawang')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-6">
        <div class="space-y-1">
            <h3 class="text-4xl font-black text-slate-800 tracking-tighter leading-none uppercase italic">
                Buku Tamu <span class="text-emerald-600 not-italic">UKPBJ</span>
            </h3>
            <div class="flex items-center gap-2 mt-2">
                <span class="h-1.5 w-10 bg-emerald-500 rounded-full"></span>
                <p class="text-slate-500 text-sm font-semibold italic">Daftar pengunjung harian kantor LPSE.</p>
            </div>
        </div>
        
        <div class="flex items-center gap-4">
            <form action="{{ route('tamu.index') }}" method="GET" id="perPageForm" class="flex items-center gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tampilkan:</label>
                <select name="per_page" onchange="document.getElementById('perPageForm').submit()" class="bg-white border-2 border-slate-100 rounded-xl px-4 py-2 text-xs font-bold text-slate-600 focus:border-emerald-500 outline-none transition-all shadow-sm">
                    <option value="5" {{ $pagination == 5 ? 'selected' : '' }}>5 Baris</option>
                    <option value="10" {{ $pagination == 10 ? 'selected' : '' }}>10 Baris</option>
                    <option value="25" {{ $pagination == 25 ? 'selected' : '' }}>25 Baris</option>
                    <option value="50" {{ $pagination == 50 ? 'selected' : '' }}>50 Baris</option>
                    <option value="all" {{ $pagination == 'all' ? 'selected' : '' }}>Semua</option>
                </select>
            </form>

            <a href="{{ route('tamu.create') }}" class="group inline-flex items-center bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold py-3.5 px-8 rounded-2xl shadow-lg shadow-emerald-100 transition-all duration-300 active:scale-95">
                <i class="fas fa-plus-circle mr-2 group-hover:rotate-90 transition-transform"></i> Registrasi Tamu Baru
            </a>
        </div>
    </div>

    <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-100 border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-emerald-600">
                        <th class="border-b border-emerald-700 px-4 py-5 text-[11px] font-black text-white uppercase tracking-widest text-center w-16">No</th>
                        <th class="border-b border-emerald-700 px-4 py-5 text-[11px] font-black text-white uppercase tracking-widest text-center">Nama Tamu</th>
                        <th class="border-b border-emerald-700 px-4 py-5 text-[11px] font-black text-white uppercase tracking-widest text-center">Asal Instansi</th>
                        <th class="border-b border-emerald-700 px-4 py-5 text-[11px] font-black text-white uppercase tracking-widest text-center">Status</th>
                        <th class="border-b border-emerald-700 px-4 py-5 text-[11px] font-black text-white uppercase tracking-widest text-center text-nowrap">Keterangan</th>
                        <th class="border-b border-emerald-700 px-4 py-5 text-[11px] font-black text-white uppercase tracking-widest text-center">Keperluan</th>
                        <th class="border-b border-emerald-700 px-4 py-5 text-[11px] font-black text-white uppercase tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($dataTamu as $tamu)
                    <tr class="hover:bg-emerald-50/50 transition-colors">
                        <td class="border-r border-slate-200 px-4 py-5 text-center font-black text-slate-900 bg-slate-50/50">
                            {{ ($dataTamu->currentPage() - 1) * $dataTamu->perPage() + $loop->iteration }}
                        </td>
                        <td class="border-r border-slate-200 px-4 py-5">
                            <span class="font-black text-slate-800 uppercase tracking-tight italic">{{ $tamu->nama }}</span>
                            {{-- Menampilkan Emoji Berdasarkan Rating --}}
        @if($tamu->rating)
            @php
                // Maping angka rating ke emoji 
                // Anda bisa mengubah emoji ini sesuai selera
                $emojis = [
                    1 => '😡', // Sangat Kurang
                    2 => '☹️', // Kurang
                    3 => '😐', // Cukup
                    4 => '🙂', // Baik
                    5 => '🤩'  // Sangat Baik
                ];
            @endphp
            <span class="text-sm" title="Rating: {{ $tamu->rating }}/5">
                {{ $emojis[$tamu->rating] ?? '⭐' }}
            </span>
        @endif
    </div>
                            <p class="text-[10px] text-emerald-600 font-bold mt-1">{{ $tamu->hp }}</p>
                        </td>
                        <td class="border-r border-slate-200 px-4 py-5 text-center text-[11px] font-bold text-slate-600 uppercase">
                            {{ $tamu->instansi }}
                        </td>
                        <td class="border-r border-slate-200 px-4 py-5 text-center">
                            <button onclick="updateStatus({{ $tamu->id }}, '{{ $tamu->status }}')" 
                                class="group flex flex-col items-center justify-center mx-auto transition-all">
                                @if($tamu->status == 'Menunggu')
                                    <span class="bg-amber-100 text-amber-700 text-[9px] font-black px-2.5 py-1 rounded-lg uppercase border border-amber-200 shadow-sm group-hover:bg-amber-500 group-hover:text-white transition-all">Menunggu Antrean</span>
                                @elseif($tamu->status == 'Sedang Dilayani')
                                    <span class="bg-blue-100 text-blue-700 text-[9px] font-black px-2.5 py-1 rounded-lg uppercase border border-blue-200 shadow-sm group-hover:bg-blue-600 group-hover:text-white transition-all">Sedang Dilayani</span>
                                @else
                                    <span class="bg-emerald-100 text-emerald-700 text-[9px] font-black px-2.5 py-1 rounded-lg uppercase border border-emerald-200 shadow-sm group-hover:bg-emerald-600 group-hover:text-white transition-all">Sudah Dilayani</span>
                                @endif
                                <span class="text-[8px] mt-1 text-slate-400 font-bold group-hover:text-slate-600 uppercase tracking-tighter">Klik Update</span>
                            </button>
                        </td>
                        <td class="border-r border-slate-200 px-4 py-5 text-center">
                            @if(strtolower($tamu->Keterangan) == 'penyedia')
                                <span class="bg-blue-600 text-white text-[9px] font-black px-2.5 py-1 rounded-lg uppercase shadow-sm">Penyedia</span>
                            @else
                                <span class="bg-slate-700 text-white text-[9px] font-black px-2.5 py-1 rounded-lg uppercase shadow-sm">Non-Penyedia</span>
                            @endif
                        </td>
                        <td class="border-r border-slate-200 px-4 py-5">
                            <p class="text-[11px] font-bold text-slate-500 italic leading-tight">{{ $tamu->Keperluan }}</p>
                            <p class="text-[9px] font-black text-emerald-800 uppercase mt-1">Bertemu: {{ $tamu->Bertemu }}</p>
                        </td>
                        <td class="px-4 py-5">
                            <div class="flex justify-center gap-1.5">
                                <a href="{{ route('tamu.show', $tamu->id) }}" class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center hover:bg-amber-500 hover:text-white transition-all border border-amber-200">
                                    <i class="fas fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('tamu.edit', $tamu->id) }}" class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center hover:bg-emerald-600 hover:text-white transition-all border border-emerald-200">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('tamu.destroy', $tamu->id) }}" method="POST" id="delete-form-{{ $tamu->id }}">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="confirmDelete({{ $tamu->id }})" class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center hover:bg-rose-600 hover:text-white transition-all border border-rose-200">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center font-bold text-slate-400 italic">Belum ada data tamu.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-slate-50 px-8 py-5 border-t border-slate-200">
            {{ $dataTamu->links() }}
        </div>
    </div>
</div>

{{-- SCRIPT UPDATE STATUS --}}
<script>
    function updateStatus(id, currentStatus) {
        Swal.fire({
            title: 'Update Pelayanan',
            text: 'Tentukan status pelayanan untuk tamu ini:',
            icon: 'info',
            input: 'radio',
            inputOptions: {
                'Menunggu': 'Menunggu Antrean',
                'Sedang Dilayani': 'Sedang Dilayani',
                'Selesai': 'Sudah Dilayani'
            },
            inputValue: currentStatus === 'Selesai' ? 'Selesai' : currentStatus,
            showCancelButton: true,
            confirmButtonColor: '#059669', 
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Update Status',
            cancelButtonText: 'Batal',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl px-10 py-3 uppercase tracking-widest text-xs font-black',
                cancelButton: 'rounded-xl px-10 py-3 uppercase tracking-widest text-xs font-black',
                input: 'text-left font-bold text-slate-600'
            },
            inputValidator: (value) => {
                if (!value) {
                    return 'Anda harus memilih salah satu status!'
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Proses pengiriman data menggunakan Fetch API
                fetch(`/tamu/${id}/update-status`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ status: result.value })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Status pelayanan telah diperbarui.',
                            icon: 'success',
                            confirmButtonColor: '#059669',
                            customClass: { popup: 'rounded-[2rem]' }
                        }).then(() => {
                            location.reload(); 
                        });
                    }
                })
                .catch(error => {
                    Swal.fire('Error', 'Terjadi kesalahan saat memperbarui status.', 'error');
                });
            }
        });
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl px-6 py-3 uppercase tracking-widest text-xs font-black',
                cancelButton: 'rounded-xl px-6 py-3 uppercase tracking-widest text-xs font-black'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>

@if(session('success'))
<script>
    Swal.fire({
        title: 'Berhasil!',
        text: "{{ session('success') }}",
        icon: 'success',
        confirmButtonColor: '#059669',
        confirmButtonText: 'OK',
        background: '#ffffff',
        customClass: {
            popup: 'rounded-[2rem]',
            confirmButton: 'rounded-xl px-10 py-3 uppercase tracking-widest text-xs font-black'
        }
    });
</script>
@endif
@endsection