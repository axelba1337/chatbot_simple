<?php

// sebagai "Memori" atau "Konteks".

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotLog extends Model
{
    protected $fillable = ['chatbot_session_id', 'role', 'message', 'raw_response'];

    protected $casts = [
        'raw_response' => 'array',
    ];
}