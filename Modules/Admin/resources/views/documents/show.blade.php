@extends('admin::layouts.app')

@section('title', $document->title)
@section('heading', $document->title)

@section('content')
{{-- Action bar --}}
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.documents.index') }}"
       class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-800">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
        Barcha hujjatlar
    </a>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.documents.chunks.create', $document) }}"
           class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Chunk qo'shish
        </a>
        <a href="{{ route('admin.documents.edit', $document) }}"
           class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
            </svg>
            Tahrirlash
        </a>
        <form method="POST" action="{{ route('admin.documents.reembed', $document) }}"
              onsubmit="return confirm('Barcha chunklar o\'chiriladi va qayta yaratiladi?')">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-medium text-amber-700 hover:bg-amber-100">
                ↻ Qayta embed
            </button>
        </form>
        <form method="POST" action="{{ route('admin.documents.destroy', $document) }}"
              onsubmit="return confirm('Hujjat va barcha chunklar o\'chiriladi?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
                O'chirish
            </button>
        </form>
    </div>
</div>

{{-- Meta cards --}}
<div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
    @foreach([
        ['label' => 'Fayl', 'value' => $document->original_filename ?? '—'],
        ['label' => 'Chunklar', 'value' => $chunks->total() . ' ta'],
        ['label' => 'Content', 'value' => number_format(strlen($document->content)) . ' belgi'],
        ['label' => 'Yuklangan', 'value' => $document->created_at->format('d.m.Y')],
    ] as $card)
    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        <p class="text-xs text-gray-500">{{ $card['label'] }}</p>
        <p class="mt-1 text-sm font-medium text-gray-900 truncate" title="{{ $card['value'] }}">{{ $card['value'] }}</p>
    </div>
    @endforeach
</div>

{{-- Chunks table --}}
<div class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
        <h2 class="text-sm font-semibold text-gray-900">
            Chunklar
            <span class="ml-1 rounded-full bg-gray-100 px-2 py-0.5 text-xs font-normal text-gray-600">
                {{ $chunks->total() }}
            </span>
        </h2>
        <span class="text-xs text-gray-400">Sahifa {{ $chunks->currentPage() }} / {{ $chunks->lastPage() }}</span>
    </div>

    @forelse($chunks as $i => $chunk)
    <div class="group border-b border-gray-50 last:border-0 px-6 py-4 hover:bg-gray-50 transition-colors">
        <div class="flex items-start gap-3">
            {{-- Number --}}
            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-semibold text-indigo-700">
                {{ ($chunks->currentPage() - 1) * $chunks->perPage() + $i + 1 }}
            </span>

            {{-- Content --}}
            <div class="flex-1 min-w-0">
                <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $chunk->content }}</p>
                <div class="mt-2 flex items-center gap-3 text-xs text-gray-400">
                    <span>{{ number_format(strlen($chunk->content)) }} belgi</span>
                    <span>·</span>
                    <span>{{ $chunk->embedding ? '✓ Embedding bor' : '⚠ Embedding yo\'q' }}</span>
                    <span>·</span>
                    <span>{{ $chunk->created_at->format('d.m.Y H:i') }}</span>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex shrink-0 items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                <a href="{{ route('admin.documents.chunks.edit', [$document, $chunk]) }}"
                   class="rounded-md border border-gray-200 bg-white p-1.5 text-gray-500 hover:text-indigo-600 hover:border-indigo-300">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487z"/>
                    </svg>
                </a>
                <form method="POST"
                      action="{{ route('admin.documents.chunks.destroy', [$document, $chunk]) }}"
                      onsubmit="return confirm('Chunkni o\'chirasizmi?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="rounded-md border border-gray-200 bg-white p-1.5 text-gray-500 hover:text-red-600 hover:border-red-300">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="px-6 py-16 text-center">
        <p class="text-gray-400 text-sm">Hali chunk yo'q.</p>
        <a href="{{ route('admin.documents.chunks.create', $document) }}"
           class="mt-3 inline-flex items-center gap-1 text-sm text-indigo-600 hover:text-indigo-800">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Birinchi chunkni qo'shing
        </a>
    </div>
    @endforelse
</div>

@if($chunks->hasPages())
<div class="mt-4">{{ $chunks->links() }}</div>
@endif
@endsection
