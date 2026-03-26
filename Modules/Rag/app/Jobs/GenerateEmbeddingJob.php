<?php

namespace Modules\Rag\Jobs;

use App\Models\Document;
use App\Models\DocumentChunk;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Modules\Rag\Services\OpenAIService;

class GenerateEmbeddingJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $timeout = 300;
    public int $backoff = 15;

    public function __construct(private int $documentId) {}

    public function handle(OpenAIService $openai): void
    {
        $document = Document::findOrFail($this->documentId);

        $document->chunks()->delete();

        foreach ($this->splitIntoChunks($document->content ?? '') as $chunkText) {
            if (mb_strlen(trim($chunkText)) < 20) {
                continue;
            }

            $embedding = $openai->embed($chunkText);
            $vector = '[' . implode(',', $embedding) . ']';

            $chunk = DocumentChunk::create([
                'document_id' => $document->id,
                'content'     => $chunkText,
            ]);

            DB::statement(
                'UPDATE document_chunks SET embedding = CAST(? AS vector) WHERE id = ?',
                [$vector, $chunk->id]
            );
        }
    }

    /**
     * @return string[]
     */
    private function splitIntoChunks(string $text, int $chunkSize = 800): array
    {
        $sentences = preg_split('/(?<=[.!?])\s+/u', trim($text)) ?: [trim($text)];
        $chunks = [];
        $current = '';

        foreach ($sentences as $sentence) {
            if (mb_strlen($current) + mb_strlen($sentence) > $chunkSize && $current !== '') {
                $chunks[] = trim($current);
                $current = '';
            }
            $current .= ' ' . $sentence;
        }

        if (trim($current) !== '') {
            $chunks[] = trim($current);
        }

        return array_values(array_filter($chunks));
    }
}
