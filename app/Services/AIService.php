<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AIService
{
    private $apiKey;

    public function __construct()
    {
        $this->apiKey = env('OPENAI_API_KEY');
    }

    public function chat($message)
    {
        $response = Http::withToken($this->apiKey)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'user', 'content' => $message]
                ],
            ]);

        $data = $response->json();

        if ($response->failed()) {
            return $data['error']['message'] ?? 'API Error';
        }

        return $data['choices'][0]['message']['content']
            ?? 'No response from AI';
    }

    public function generateBlog($topic)
    {
        $prompt = "Write a detailed blog post about: " . $topic;

        return $this->chat($prompt);
    }
}
