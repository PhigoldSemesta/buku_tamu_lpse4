<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung total semua tamu 
        $totalTamu = Tamu::count();

        // 2. Hitung jumlah instansi unik 
        $totalInstansi = Tamu::distinct('instansi')->count('instansi');

        // 3. Komposisi Profil (Data untuk Doughnut Chart) 🍩
        $jumlahPenyedia = Tamu::where('Keterangan', 'Penyedia')->count();
        $jumlahNonPenyedia = Tamu::where('Keterangan', 'non-Penyedia')->count();

        // Mengelompokkan berdasarkan instansi, menghitung jumlahnya, 
// lalu mengambil 5 yang terbanyak
$topInstansi = Tamu::select('instansi', 'Keterangan', DB::raw('count(*) as total'))
    ->groupBy('instansi', 'Keterangan')
    ->orderBy('total', 'desc')
    ->take(5)
    ->get();



        // 5. Analisis Jam Sibuk (Data untuk Bar Chart) 📊
        // Kita mengambil jam dari created_at dan menghitung jumlah tamunya
        $dataJamSibuk = Tamu::select(DB::raw('HOUR(created_at) as jam'), DB::raw('count(*) as total'))
            ->groupBy('jam')
            ->orderBy('jam', 'asc')
            ->get();

        // Menyiapkan label jam (misal: 08:00) dan datanya untuk JavaScript
        $labelsJam = $dataJamSibuk->map(function ($item) {
            return sprintf('%02d:00', $item->jam);
        });
        $valuesJam = $dataJamSibuk->pluck('total');

        // 6. Logika Pelanggaran SLA (Menunggu > 30 Menit) ⚠️
        $waktuBatas = now()->subMinutes(30);
        $jumlahTamuKritisSLA = Tamu::where('status', 'Menunggu')
            ->where('created_at', '<', $waktuBatas)
            ->count();

        // 7. Indeks Kepuasan (Rata-rata Rating) ⭐
        $nilaiRatingTamu = Tamu::avg('rating') ?? 0;

        return view('layouts.dashboard', compact(
            'totalTamu', 
            'totalInstansi', 
            'jumlahPenyedia', 
            'jumlahNonPenyedia',
            'topInstansi',
            'labelsJam',
            'valuesJam',
            'jumlahTamuKritisSLA',
            'nilaiRatingTamu'
        ));
    }
}