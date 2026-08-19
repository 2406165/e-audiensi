<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pegawai extends Model
{
    protected $fillable = [
        'user_id',
        'nip',
        'nama_lengkap',
        'pangkat_golongan',
        'jabatan',
        'role',
        'no_hp',
    ];

    /**
     * Get the user that owns the pegawai data.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
