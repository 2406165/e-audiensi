<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nomor_registrasi')->unique();
            $table->string('perihal');
            $table->text('deskripsi');
            $table->string('file_permohonan'); // Path ke file PDF (Max 5MB)
            $table->string('status_saat_ini')->default('Tahap 1: Menunggu Registrasi TU');
            $table->dateTime('jadwal_pelaksanaan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
