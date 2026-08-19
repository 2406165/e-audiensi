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
        Schema::create('disposisis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuans')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // Pembuat disposisi
            $table->string('pengirim_role');
            $table->string('penerima_role');
            $table->enum('sifat_surat', ['Sangat Segera', 'Segera', 'Biasa'])->default('Biasa');
            $table->text('catatan')->nullable();
            $table->enum('status', ['Menunggu', 'Dibaca', 'Diteruskan', 'Selesai'])->default('Menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disposisis');
    }
};
