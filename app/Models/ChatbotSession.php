<?php

// sebagai "Identitas" atau "Ruang Chat".

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotSession extends Model
{
    protected $fillable = ['session_token', 'metadata'];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function logs()
    {
        return $this->hasMany(ChatbotLog::class);
    }
}