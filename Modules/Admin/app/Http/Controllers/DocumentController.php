<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Modules\Rag\Jobs\GenerateEmbeddingJob;

class DocumentController extends Controller
{
    public function index(): View
    {
        $documents = Document::withCount('chunks')->latest()->paginate(15);

        return view('admin::documents.index', compact('documents'));
    }

    public function create(): View
    {
        return view('admin::documents.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:txt,pdf', 'max:40960'],
        ]);

        /** @var UploadedFile $file */
        $file = $request->file('file');
        $content = $this->extractText($file);

        if (strlen($content) < 20) {
            return back()->withInput()->withErrors([
                'file' => 'Fayldan matn ajratib olinmadi. PDF skanerlangan (rasm) bo\'lmasligi kerak. TXT formatini sinab ko\'ring.',
            ]);
        }

        $document = Document::create([
            'title' => $request->input('title'),
            'content' => $content,
            'original_filename' => $file->getClientOriginalName(),
        ]);

        GenerateEmbeddingJob::dispatch($document->id);

        return redirect()->route('admin.documents.show', $document)
            ->with('success', "«{$document->title}» yuklandi. Embedding yaratilmoqda...");
    }

    public function show(Document $document): View
    {
        $chunks = $document->chunks()->paginate(20);

        return view('admin::documents.show', compact('document', 'chunks'));
    }

    public function edit(Document $document): View
    {
        return view('admin::documents.edit', compact('document'));
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:20'],
        ]);

        $document->update([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
        ]);

        return redirect()->route('admin.documents.show', $document)
            ->with('success', 'Hujjat yangilandi.');
    }

    public function reembed(Document $document): RedirectResponse
    {
        $document->chunks()->delete();
        GenerateEmbeddingJob::dispatch($document->id);

        return back()->with('success', 'Barcha chunklar o\'chirildi. Qayta embedding boshlanди...');
    }

    public function destroy(Document $document): RedirectResponse
    {
        $title = $document->title;
        $document->delete();

        return redirect()->route('admin.documents.index')
            ->with('success', "«{$title}» o'chirildi.");
    }

    private function extractText(UploadedFile $file): string
    {
        if ($file->getMimeType() === 'application/pdf') {
            $path = escapeshellarg($file->getRealPath());
            $raw = shell_exec("pdftotext -q -layout {$path} -");
            $text = is_string($raw) ? $raw : '';
        } else {
            $contents = file_get_contents($file->getRealPath() ?: '');
            $text = is_string($contents) ? $contents : '';
        }

        $text = preg_replace('/[^\P{C}\n\t ]/u', '', $text) ?? '';
        $text = preg_replace('/\n{3,}/', "\n\n", $text) ?? '';

        return trim($text);
    }
}
