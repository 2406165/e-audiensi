<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Audience extends Model
{
    protected $fillable = [
        'user_id', 'registration_number', 'subject', 
        'description', 'document_path', 'status', 'scheduled_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dispositions()
    {
        return $this->hasMany(Disposition::class);
    }
}