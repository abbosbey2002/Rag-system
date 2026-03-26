<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentChunk;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Rag\Services\OpenAIService;

class ChunkController extends Controller
{
    public function __construct(private OpenAIService $openai) {}

    public function create(Document $document): View
    {
        return view('admin::chunks.create', compact('document'));
    }

    public function store(Request $request, Document $document): RedirectResponse
    {
        $request->validate([
            'content' => ['required', 'string', 'min:20'],
        ]);

        $content = trim($request->input('content'));
        $embedding = $this->openai->embed($content);
        $vector = '['.implode(',', $embedding).']';

        $chunk = DocumentChunk::create([
            'document_id' => $document->id,
            'content' => $content,
        ]);

        DB::statement('UPDATE document_chunks SET embedding = CAST(? AS vector) WHERE id = ?', [
            $vector, $chunk->id,
        ]);

        return redirect()->route('admin.documents.show', $document)
            ->with('success', 'Yangi chunk qo\'shildi va embedding yaratildi.');
    }

    public function edit(Document $document, DocumentChunk $chunk): View
    {
        abort_if($chunk->document_id !== $document->id, 404);

        return view('admin::chunks.edit', compact('document', 'chunk'));
    }

    public function update(Request $request, Document $document, DocumentChunk $chunk): RedirectResponse
    {
        abort_if($chunk->document_id !== $document->id, 404);

        $request->validate([
            'content' => ['required', 'string', 'min:20'],
        ]);

        $content = trim($request->input('content'));
        $embedding = $this->openai->embed($content);
        $vector = '['.implode(',', $embedding).']';

        $chunk->update(['content' => $content]);

        DB::statement('UPDATE document_chunks SET embedding = CAST(? AS vector) WHERE id = ?', [
            $vector, $chunk->id,
        ]);

        return redirect()->route('admin.documents.show', $document)
            ->with('success', 'Chunk yangilandi va embedding qayta yaratildi.');
    }

    public function destroy(Document $document, DocumentChunk $chunk): RedirectResponse
    {
        abort_if($chunk->document_id !== $document->id, 404);

        $chunk->delete();

        return back()->with('success', 'Chunk o\'chirildi.');
    }
}
