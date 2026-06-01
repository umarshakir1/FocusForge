<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OpenRouterService
{
    public function ask(string $prompt): string
    {
        $res = Http::timeout(30)->withHeaders([
            'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            'Content-Type'  => 'application/json',
            'HTTP-Referer'  => 'http://localhost',
            'X-Title'       => 'FocusForge',
        ])->post('https://openrouter.ai/api/v1/chat/completions', [
            'model'      => env('OPENROUTER_MODEL', 'meta-llama/llama-3.1-8b-instruct:free'),
            'messages'   => [['role' => 'user', 'content' => $prompt]],
            'max_tokens' => 400,
        ]);

        $body = $res->json();

        if (isset($body['error'])) {
            return 'API Error: ' . ($body['error']['message'] ?? json_encode($body['error']));
        }

        return $body['choices'][0]['message']['content'] ?? ('Unexpected response: ' . $res->body());
    }
}
