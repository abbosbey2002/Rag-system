<?php

namespace Modules\Rag\Services;

use OpenAI\Client;

class OpenAIService
{
    private Client $client;

    public function __construct()
    {
        $this->client = \OpenAI::client(config('services.openai.api_key'));
    }

    /**
     * @return float[]
     */
    public function embed(string $text): array
    {
        $response = $this->client->embeddings()->create([
            'model' => config('services.openai.embedding_model', 'text-embedding-3-small'),
            'input' => $text,
        ]);

        return $response->embeddings[0]->embedding;
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function chat(array $messages): string
    {
        $response = $this->client->chat()->create([
            'model' => config('services.openai.chat_model', 'gpt-4o-mini'),
            'messages' => $messages,
            'max_tokens' => 1024,
            'temperature' => 0.3,
        ]);

        return $response->choices[0]->message->content ?? '';
    }
}
