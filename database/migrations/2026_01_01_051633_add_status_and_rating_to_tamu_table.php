<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan perubahan (Run the migrations).
     */
    public function up(): void
    {
        Schema::table('tamu', function (Blueprint $table) {
            // 1. Menambahkan kolom status 🚦
            $table->enum('status', ['Menunggu', 'Sedang Dilayani', 'Selesai'])
                  ->default('Menunggu')
                  ->after('Bertemu');

            // 2. Menambahkan kolom rating ⭐
            // Menggunakan tinyInteger karena nilainya hanya 1-5 (lebih efisien)
            $table->tinyInteger('rating')->nullable()->after('status');

            // 3. Menambahkan kolom alasan rating ✍️
            $table->text('alasan_rating')->nullable()->after('rating');
        });
    }

    /**
     * Batalkan perubahan (Reverse the migrations).
     */
    public function down(): void
    {
        Schema::table('tamu', function (Blueprint $table) {
            // Menghapus kolom jika migration di-rollback
            $table->dropColumn(['status', 'rating', 'alasan_rating']);
        });
    }
};