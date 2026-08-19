<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disposition extends Model
{
    protected $fillable = [
        'audience_id', 'sender_id', 'receiver_id', 'instruction'
    ];

    public function audience()
    {
        return $this->belongsTo(Audience::class);
    }

    // Relasi ke User yang mengirim disposisi
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Relasi ke User yang menerima disposisi
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}