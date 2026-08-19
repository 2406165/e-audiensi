<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles; // Tambahkan ini

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles; // Sisipkan HasRoles di sini

    protected $fillable = [
        'name', 'email', 'password', 'google_id', 'nik', 'photo'
    ];

    // Relasi: Satu user (Pemohon) bisa memiliki banyak pengajuan audiensi
    public function audiences()
    {
        return $this->hasMany(Audience::class);
    }

    public function pegawai()
    {
        return $this->hasOne(Pegawai::class);
    }
}