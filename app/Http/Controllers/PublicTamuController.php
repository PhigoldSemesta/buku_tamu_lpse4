<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class PublicTamuController extends Controller
{
    // Menampilkan halaman registrasi untuk tamu (Scan QR)
    public function create()
    {
        return view('v_tamu_public.create');
    }

    // Menyimpan data tamu dari jalur publik
    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'instansi'  => 'required|string|max:255',
            'hp'        => 'required|max:13',
            'Keterangan' => 'required',
            'Keperluan' => 'required',
            'Bertemu'   => 'required',
            'rating'    => 'required|numeric|min:1|max:5',
        ]);

        Tamu::create($request->all());

        // Diarahkan ke halaman sukses, bukan ke daftar tamu admin
        return redirect()->route('public.tamu.success');
    }

    // Menampilkan halaman sukses setelah mengisi data
    public function success()
    {
        return view('v_tamu_public.success');
    }
}