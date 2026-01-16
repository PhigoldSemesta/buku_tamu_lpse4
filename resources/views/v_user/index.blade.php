@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="bg-white rounded-[2rem] shadow-xl shadow-slate-100 border border-slate-200 overflow-hidden">
    <div class="p-8 border-b border-emerald-50 bg-emerald-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight uppercase italic">
                Daftar Pengguna <span class="text-emerald-600 not-italic">Sistem</span>
            </h2>
            <div class="flex items-center gap-2 mt-1">
                <span class="h-1 w-8 bg-emerald-500 rounded-full"></span>
                <p class="text-sm text-slate-500 font-semibold italic">Kelola hak akses dan informasi akun pengguna.</p>
            </div>
        </div>
        <a href="{{ route('users.create') }}" class="group inline-flex items-center bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold py-3 px-6 rounded-2xl shadow-lg shadow-emerald-100 transition-all duration-300 active:scale-95">
            <i class="fas fa-plus-circle mr-2 group-hover:rotate-90 transition-transform"></i> Tambah User Baru
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-emerald-600">
                    <th class="px-6 py-5 text-[11px] font-black text-white uppercase tracking-widest text-center w-20">No</th>
                    <th class="px-6 py-5 text-[11px] font-black text-white uppercase tracking-widest">Nama Lengkap</th>
                    <th class="px-6 py-5 text-[11px] font-black text-white uppercase tracking-widest text-center">Email</th>
                    <th class="px-6 py-5 text-[11px] font-black text-white uppercase tracking-widest text-center">Role</th>
                    <th class="px-6 py-5 text-[11px] font-black text-white uppercase tracking-widest text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $user)
                <tr class="hover:bg-emerald-50/50 transition-colors">
                    <td class="px-6 py-4 text-center font-black text-slate-900 bg-slate-50/30 border-r border-slate-100 italic">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-black text-slate-800 uppercase tracking-tight italic">{{ $user->name }}</div>
                    </td>
                    <td class="px-6 py-4 text-center text-[11px] font-bold text-slate-600 uppercase">
                        {{ $user->email }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-wider shadow-sm border {{ $user->role === 'administrator' ? 'bg-purple-100 text-purple-700 border-purple-200' : 'bg-blue-100 text-blue-700 border-blue-200' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center items-center gap-2">
                            <a href="{{ route('users.show', $user->id) }}" 
                               class="w-9 h-9 flex items-center justify-center rounded-xl bg-blue-100 text-blue-700 hover:bg-blue-600 hover:text-white transition-all border border-blue-200 shadow-sm"
                               title="Lihat Detail">
                                <i class="fas fa-eye text-xs"></i>
                            </a>

                            <a href="{{ route('users.edit', $user->id) }}" 
                               class="w-9 h-9 flex items-center justify-center rounded-xl bg-amber-100 text-amber-700 hover:bg-amber-500 hover:text-white transition-all border border-amber-200 shadow-sm"
                               title="Edit User">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" id="delete-form-{{ $user->id }}" class="m-0 p-0">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="konfirmasiHapus('{{ $user->id }}')" 
                                        class="w-9 h-9 flex items-center justify-center rounded-xl bg-rose-100 text-rose-700 hover:bg-rose-600 hover:text-white transition-all border border-rose-200 shadow-sm"
                                        title="Hapus User">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    /**
     * Skrip Konfirmasi Hapus (SweetAlert2)
     */
    function konfirmasiHapus(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data user yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#ffffff',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl px-6 py-3 uppercase tracking-widest text-xs font-black',
                cancelButton: 'rounded-xl px-6 py-3 uppercase tracking-widest text-xs font-black'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>

{{-- Notifikasi Sukses (SweetAlert2) --}}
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