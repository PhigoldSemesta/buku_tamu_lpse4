<?php

namespace Database\Seeders;

use App\Models\tamu; // Pastikan nama model sesuai (tamu atau Tamu)
use Illuminate\Database\Seeder;
use App\Models\User; // Import model User
use Illuminate\Support\Facades\Hash; // Import Hash untuk password

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
        // --- 1. SEEDER UNTUK USER ---
        
        
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
// Membuat Administrator
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'), // Password dienkripsi
            'role' => 'administrator',
        ]);

        // Membuat User Biasa (Petugas)
        User::create([
            'name' => 'Petugas Helpdesk',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);


        $dataTamu = [
            [
                'nama' => 'Farid Abdul Kholiq',
                'instansi' => 'CV. SAFANA',
                'hp' => '081234567890',
                'Keterangan' => 'non-Penyedia',
                'Keperluan' => 'Konsultasi Aplikasi SIRUP',
                'Bertemu' => 'Dede Kurniawan',
                'status' => 'Selesai',
                'rating' => 5,
                'alasan_rating' => 'Pelayanan sangat cepat dan membantu.',
            ],
            [
                'nama' => 'Budi Santoso',
                'instansi' => 'PT. Maju Bersama',
                'hp' => '081122334455',
                'Keterangan' => 'Penyedia',
                'Keperluan' => 'Verifikasi Aplikasi SIKAP',
                'Bertemu' => 'Tolib Sutrisno ST',
                'status' => 'Sedang Dilayani',
                'rating' => null,
                'alasan_rating' => null,
            ],
            [
                'nama' => 'Siti Aminah',
                'instansi' => 'Dinas Pendidikan',
                'hp' => '085566778899',
                'Keterangan' => 'non-Penyedia',
                'Keperluan' => 'Konsultasi SPSE/INAPROC',
                'Bertemu' => 'Dede Kurniawan',
                'status' => 'Menunggu',
                'rating' => null,
                'alasan_rating' => null,
            ],
            [
                'nama' => 'Hendra Wijaya',
                'instansi' => 'CV. Tekno Utama',
                'hp' => '081399887766',
                'Keterangan' => 'Penyedia',
                'Keperluan' => 'Konsultasi Aplikasi E-Katalog',
                'Bertemu' => 'Tolib Sutrisno ST',
                'status' => 'Selesai',
                'rating' => 4,
                'alasan_rating' => 'Penjelasan cukup jelas, terima kasih.',
            ],
            [
                'nama' => 'Dewi Sartika',
                'instansi' => 'Puskesmas Melati',
                'hp' => '082144556677',
                'Keterangan' => 'non-Penyedia',
                'Keperluan' => 'Konsultasi Aplikasi SIRUP',
                'Bertemu' => 'Dede Kurniawan',
                'status' => 'Selesai',
                'rating' => 5,
                'alasan_rating' => 'Sangat ramah dan solutif.',
            ],
            [
                'nama' => 'Rian Hidayat',
                'instansi' => 'PT. Konstruksi Jaya',
                'hp' => '087711223344',
                'Keterangan' => 'Penyedia',
                'Keperluan' => 'Verifikasi Aplikasi SIKAP',
                'Bertemu' => 'Tolib Sutrisno ST',
                'status' => 'Menunggu',
                'rating' => null,
                'alasan_rating' => null,
            ],
            [
                'nama' => 'Lani Cahyani',
                'instansi' => 'Kecamatan Bogor Barat',
                'hp' => '081200998877',
                'Keterangan' => 'non-Penyedia',
                'Keperluan' => 'Konsultasi Aplikasi SIRUP',
                'Bertemu' => 'Dede Kurniawan',
                'status' => 'Selesai',
                'rating' => 3,
                'alasan_rating' => 'Antrean agak lama, tapi petugas membantu.',
            ],
            [
                'nama' => 'Andi Pratama',
                'instansi' => 'CV. Media Grafika',
                'hp' => '085233445566',
                'Keterangan' => 'Penyedia',
                'Keperluan' => 'Lainnya',
                'Bertemu' => 'Tolib Sutrisno ST',
                'status' => 'Sedang Dilayani',
                'rating' => null,
                'alasan_rating' => null,
            ],
            [
                'nama' => 'Rina Marlina',
                'instansi' => 'Universitas Terbuka',
                'hp' => '081311223355',
                'Keterangan' => 'non-Penyedia',
                'Keperluan' => 'Konsultasi Aplikasi E-Katalog',
                'Bertemu' => 'Dede Kurniawan',
                'status' => 'Selesai',
                'rating' => 5,
                'alasan_rating' => 'Proses verifikasi sangat cepat.',
            ],
            [
                'nama' => 'Eko Prasetyo',
                'instansi' => 'PT. Global Solusi',
                'hp' => '081199880011',
                'Keterangan' => 'Penyedia',
                'Keperluan' => 'Verifikasi Aplikasi SIKAP',
                'Bertemu' => 'Tolib Sutrisno ST',
                'status' => 'Selesai',
                'rating' => 2,
                'alasan_rating' => 'Aplikasi SIKAP sedang maintenance saat kunjungan.',
            ],
        ];

        foreach ($dataTamu as $item) {
            tamu::create($item);
        }
    }
}