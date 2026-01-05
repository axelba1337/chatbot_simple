<?php

// sebagai Interface Large Language Model untuk memastikan fleksibilitas

namespace App\Services;

interface LLMInterface
{
    public function generateContent(string $prompt, array $history = []): array;
}