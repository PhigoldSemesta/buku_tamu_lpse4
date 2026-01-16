<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan import ini ada di baris paling atas
use App\Exports\TamuExport;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Http\Request;
use App\Models\Tamu;


class TamuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Mengambil nilai 'per_page' dari input, defaultnya adalah 5
    $pagination = $request->input('per_page', 5);

    // Jika user memilih 'all', kita ambil semua data tanpa limit
    if ($pagination == 'all') {
        $dataTamu = Tamu::latest()->paginate(Tamu::count());
    } else {
        $dataTamu = Tamu::latest()->paginate($pagination);
    }

    // Tetap mengirimkan parameter ke URL saat pindah halaman
    $dataTamu->appends(['per_page' => $pagination]);

    return view('v_tamu.index', compact('dataTamu', 'pagination'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('v_tamu.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request);
        // 1. Validasi input sesuai dengan struktur Migration
   $validatedData = $request->validate([
        'nama'       => 'required|string|max:255',
        'instansi'   => 'required|string|max:255',
        'hp'         => 'required|string|max:13',
        'Keterangan' => 'required|in:Penyedia,non-Penyedia',
        'Keperluan'  => 'required',
        'Bertemu'    => 'required',
        
        // Tambahkan ini agar rating dan alasan tersimpan
        'rating'     => 'nullable|integer|min:1|max:5', 
        'alasan'     => 'nullable|string',
    ]);

    \App\Models\Tamu::create($validatedData);

    return redirect()->route('tamu.index')->with('success', 'Data kunjungan berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Mengambil data tamu berdasarkan ID atau gagal jika tidak ditemukan
    $tamu = \App\Models\Tamu::findOrFail($id);

    // Mengirim data ke view v_tamu.show
    return view('v_tamu.show', compact('tamu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Mencari data tamu yang akan diedit
    $tamu = \App\Models\Tamu::findOrFail($id);
    
    return view('v_tamu.edit', compact('tamu'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, string $id)
{
    // 1. Validasi dengan aturan yang ketat
    $validatedData = $request->validate([
        'nama'       => 'required|string|max:255',
        'instansi'   => 'required|string|max:255',
        'hp'         => 'required|string|max:13',
        'Keterangan' => 'required|in:Penyedia,non-Penyedia',
        'Keperluan'  => 'required|in:Konsultasi SPSE/INAPROC,Konsultasi Aplikasi SIRUP,Konsultasi Aplikasi SIKAP,Verifikasi Aplikasi SIKAP,Konsultasi Aplikasi E-Katalog,Lainnya',
        'Bertemu'    => 'required|in:Dede Kurniawan,Tolib Sutrisno ST,Lainnya', // Perhatikan: Tanpa koma pada gelar
        'rating'     => 'nullable|integer|min:1|max:5',
        'alasan'     => 'nullable|string',
    ]);

    // 2. Eksekusi Update
    $tamu = \App\Models\Tamu::findOrFail($id);
    $tamu->update($validatedData);

    // 3. Redirect ke index dengan sinyal sukses untuk Modal
    return redirect()->route('tamu.index')->with('success', 'Data pengunjung berhasil diperbarui!');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // 1. Cari data berdasarkan ID
    $tamu = \App\Models\Tamu::findOrFail($id);

    // 2. Hapus data tersebut
    $tamu->delete();

    // 3. Kembalikan ke halaman index dengan pesan sukses
    // Pesan ini akan ditangkap oleh SweetAlert yang sudah kita pasang di index.blade.php
    return redirect()->route('tamu.index')->with('success', 'Data pengunjung berhasil dihapus selamanya!');
    }

    public function laporan()
{
    return view('v_tamu.laporan');
}

public function cetakLaporan(Request $request)
{
    // 1. Validasi Input
    $request->validate([
        'tgl_mulai' => 'required|date',
        'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
    ], [
        'tgl_selesai.after_or_equal' => 'Tanggal selesai tidak boleh mendahului tanggal mulai.'
    ]);

    $tgl_mulai = $request->tgl_mulai;
    $tgl_selesai = $request->tgl_selesai;

    // 2. Ambil Data dengan Filter Waktu Lengkap
    $dataTamu = \App\Models\Tamu::whereBetween('created_at', [
        $tgl_mulai . ' 00:00:00', 
        $tgl_selesai . ' 23:59:59'
    ])->oldest()->get(); // Mengurutkan dari yang paling lama ke terbaru

    // 3. Hitung Statistik Sederhana untuk Laporan
    $totalPenyedia = $dataTamu->where('Keterangan', 'Penyedia')->count();
    $totalNonPenyedia = $dataTamu->where('Keterangan', 'non-Penyedia')->count();

    // 4. Generate PDF
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('v_tamu.cetak_pdf', compact(
        'dataTamu', 
        'tgl_mulai', 
        'tgl_selesai',
        'totalPenyedia',
        'totalNonPenyedia'
    ))->setPaper('a4', 'portrait'); // Mengatur ukuran kertas

    // 5. Unduh Otomatis
    $filename = 'LAPORAN_TAMU_LPSE_' . date('dmy', strtotime($tgl_mulai)) . '_SD_' . date('dmy', strtotime($tgl_selesai)) . '.pdf';
    return $pdf->download($filename);
}

public function cetakExcel(Request $request)
{
    $request->validate([
        'tgl_mulai' => 'required|date',
        'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
    ]);

    $nama_file = 'Laporan_Tamu_' . $request->tgl_mulai . '_sd_' . $request->tgl_selesai . '.xlsx';

    return Excel::download(new TamuExport($request->tgl_mulai, $request->tgl_selesai), $nama_file);
}

public function updateStatus(Request $request, $id)
{
    $tamu = \App\Models\Tamu::findOrFail($id);
    $tamu->status = $request->status;
    $tamu->save();

    return response()->json(['success' => true]);
}

}
