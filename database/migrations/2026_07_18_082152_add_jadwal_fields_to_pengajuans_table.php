<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom detail jadwal audiensi yang diisi oleh Notulen Komisi
     * saat memutuskan bahwa jadwal tersedia (Cocok).
     */
    public function up(): void
    {
        Schema::table('pengajuans', function (Blueprint $table) {
            $table->date('tanggal_audiensi')->nullable()->after('status_saat_ini');
            $table->string('waktu_audiensi')->nullable()->after('tanggal_audiensi');
            $table->string('tempat_audiensi')->nullable()->after('waktu_audiensi');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuans', function (Blueprint $table) {
            $table->dropColumn(['tanggal_audiensi', 'waktu_audiensi', 'tempat_audiensi']);
        });
    }
};
