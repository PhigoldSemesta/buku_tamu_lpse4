<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tamu', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('instansi');
            $table->string('hp',13);
            $table->enum('Keterangan', ['Penyedia','non-Penyedia']);
            $table->enum('Keperluan', ['Konsultasi SPSE/INAPROC','Konsultasi Aplikasi SIRUP','Konsultasi Aplikasi SIKAP','Verifikasi Aplikasi SIKAP','Konsultasi Aplikasi E-Katalog','Lainnya']);
            $table->enum('Bertemu', ['Dede Kurniawan','Tolib Sutrisno ST','Lainnya']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tamus');
    }
};
