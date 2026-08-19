<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pengajuan extends Model
{
    protected $fillable = [
        'user_id',
        'nomor_registrasi',
        'perihal',
        'deskripsi',
        'file_permohonan',
        'status_saat_ini',
        'jadwal_pelaksanaan',
        'tanggal_audiensi',
        'waktu_audiensi',
        'tempat_audiensi',
    ];

    protected $casts = [
        'jadwal_pelaksanaan' => 'datetime',
        'tanggal_audiensi'   => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function trackings(): HasMany
    {
        return $this->hasMany(TrackingPengajuan::class);
    }

    public function dokumenBalasans(): HasMany
    {
        return $this->hasMany(DokumenBalasan::class);
    }
}
