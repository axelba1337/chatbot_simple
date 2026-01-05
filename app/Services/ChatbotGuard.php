<?php

// memvalidasi input, mencegah injeksi prompt, dan memastikan keamanan.

namespace App\Services;

use Exception;
use Illuminate\Http\Request;

class ChatbotGuard
{
    /**
     * Memvalidasi request masuk.
     */
    public function validateRequest(Request $request): array
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
            'session_token' => 'required|string',
        ]);

        $this->detectInjection($validated['message']);

        return $validated;
    }

    /**
     * Mendeteksi pola berbahaya atau prompt injection sederhana.
     */
    protected function detectInjection(string $message): void
    {
        // Contoh blacklist sederhana
        $blacklist = ['ignore previous instructions', 'drop table', 'system override'];
        
        foreach ($blacklist as $term) {
            if (stripos($message, $term) !== false) {
                throw new Exception("Security Alert: Pesan mengandung kata kunci terlarang.");
            }
        }
    }
    
    /**
     * (Opsional) Rate Limiting logic bisa diletakkan di sini
     */
}