<?php

namespace Modules\Rag\Services;

use Illuminate\Support\Facades\DB;

class RagService
{
    public function __construct(private OpenAIService $openai) {}

    /**
     * @return string[]
     */
    public function getRelevantChunks(string $question, int $limit = 5): array
    {
        $embedding = $this->openai->embed($question);
        $vector = '['.implode(',', $embedding).']';

        $rows = DB::select(
            'SELECT content
             FROM document_chunks
             WHERE embedding IS NOT NULL
               AND length(content) > 10
             ORDER BY embedding <=> CAST(? AS vector)
             LIMIT ?',
            [$vector, $limit]
        );

        return array_column($rows, 'content');
    }

    /**
     * @param  string[]  $chunks
     * @return array<int, array{role: string, content: string}>
     */
    public function buildPrompt(string $question, array $chunks): array
    {
        $context = implode("\n\n", $chunks) ?: 'No context available.';

        $raw = config('rag.system_prompt');
        $systemPrompt = is_string($raw) ? $raw : '';
        $systemPrompt = str_replace('{context}', $context, $systemPrompt);
        $systemPrompt = str_replace('{question}', $question, $systemPrompt);

        return [
            [
                'role' => 'system',
                'content' => $systemPrompt,
            ],
            [
                'role' => 'user',
                'content' => $question,
            ],
        ];
    }
}
