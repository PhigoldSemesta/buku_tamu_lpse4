<?php

namespace App\Exports;

use App\Models\Tamu;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TamuExport implements FromQuery, WithHeadings, WithMapping
{
    protected $tgl_mulai, $tgl_selesai;

    // Menangkap filter tanggal dari Controller
    public function __construct($tgl_mulai, $tgl_selesai)
    {
        $this->tgl_mulai = $tgl_mulai;
        $this->tgl_selesai = $tgl_selesai;
    }

    // Mengambil data tamu berdasarkan rentang tanggal
    public function query()
    {
        return Tamu::query()->whereBetween('created_at', [
            $this->tgl_mulai . ' 00:00:00',
            $this->tgl_selesai . ' 23:59:59'
        ]);
    }

    // Menentukan judul kolom di Excel
    public function headings(): array
    {
        return ["Tanggal", "Nama Tamu", "Instansi", "Keterangan", "Kontak", "Keperluan", "Bertemu"];
    }

    // Memetakan data dari database ke kolom Excel
    public function map($tamu): array
    {
        return [
            $tamu->created_at->format('d-m-Y H:i'),
            $tamu->nama,
            $tamu->instansi,
            $tamu->Keterangan,
            $tamu->hp,
            $tamu->Keperluan,
            $tamu->Bertemu,
        ];
    }
}