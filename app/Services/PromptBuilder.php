<?php

// Menyusun konteks percakapan.

namespace App\Services;

class PromptBuilder
{
    public function buildPayload(string $newMessage, array $history = []): array
    {
        // Ambil instruksi dari config
        $systemInstruction = config('chatbot.system_instruction');

        $contents = [];

        // 1. Loop History... (Kode lama Anda)
        foreach ($history as $log) {
            $role = $log['role'] === 'user' ? 'user' : 'model';
            $contents[] = [
                'role' => $role,
                'parts' => [['text' => $log['message']]]
            ];
        }

        // 2. Pesan Baru... (Kode lama Anda)
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $newMessage]]
        ];

        return [
            // BAGIAN UNTUK SYSTEM INSTRUCTION
            'systemInstruction' => [
                'parts' => [
                    ['text' => $systemInstruction]
                ]
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => config('chatbot.temperature'),
                'maxOutputTokens' => config('chatbot.max_tokens'),
            ]
        ];
    }
}