<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;
use Exception;

class GeminiService implements LLMInterface
{
    protected $apiKey;
    protected $baseUrl;
    protected $promptBuilder;

    public function __construct(PromptBuilder $promptBuilder)
    {
        $this->apiKey = config('chatbot.api_key');
        $this->baseUrl = config('chatbot.base_url');
        $this->promptBuilder = $promptBuilder;
    }

    public function generateContent(string $prompt, array $history = []): array
    {
        $payload = $this->promptBuilder->buildPayload($prompt, $history);
        $url = "{$this->baseUrl}?key={$this->apiKey}";

        try {

            /** @var Response $response */
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post($url, $payload);

            if ($response->failed()) {
                throw new Exception("Gemini API Error: " . $response->body());
            }

            $data = $response->json();
            
            if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                return [
                    'text' => 'Maaf, saya tidak dapat memproses permintaan ini (Safety Block).',
                    'raw' => $data
                ];
            }

            $responseText = $data['candidates'][0]['content']['parts'][0]['text'];

            return [
                'text' => $responseText,
                'raw' => $data
            ];

        } catch (Exception $e) {
            throw $e;
        }
    }
}