<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracking_pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuans')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // Petugas yang mengubah status
            $table->string('tahap'); // Contoh: "Tahap 2: Pimpinan"
            $table->string('status'); // Contoh: "Disposisi Arahan"
            $table->text('catatan')->nullable(); // Pesan instruksi dari petugas
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking_pengajuans');
    }
};
