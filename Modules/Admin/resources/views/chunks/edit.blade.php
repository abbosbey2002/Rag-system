@extends('admin::layouts.app')

@section('title', 'Chunkni tahrirlash')
@section('heading', '«' . $document->title . '» — Chunk #' . $chunk->id)

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.documents.show', $document) }}"
       class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-800">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
        Orqaga
    </a>
</div>

<div class="max-w-3xl space-y-4">
    <div class="rounded-xl border border-gray-200 bg-white shadow-sm p-6">
        <p class="text-xs text-amber-700 mb-5 p-3 bg-amber-50 rounded-lg border border-amber-100">
            Saqlashda matn o'zgartiriladi va embedding avtomatik qayta yaratiladi.
        </p>

        <form method="POST" action="{{ route('admin.documents.chunks.update', [$document, $chunk]) }}">
            @csrf
            @method('PUT')

            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">
                    Matn <span class="text-red-500">*</span>
                </label>
                <textarea id="content" name="content" rows="12"
                          class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm font-mono
                                 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500
                                 @error('content') border-red-400 @enderror">{{ old('content', $chunk->content) }}</textarea>
                @error('content')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-400" id="char-count">{{ strlen($chunk->content) }} belgi</p>
            </div>

            <div class="mt-5 flex items-center gap-3">
                <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                    Saqlash
                </button>
                <a href="{{ route('admin.documents.show', $document) }}"
                   class="text-sm text-gray-600 hover:text-gray-900">Bekor qilish</a>
            </div>
        </form>
    </div>

    {{-- Delete --}}
    <div class="rounded-xl border border-red-100 bg-red-50 p-5">
        <h3 class="text-sm font-semibold text-red-900 mb-1">Chunkni o'chirish</h3>
        <p class="text-xs text-red-700 mb-3">Bu amal qaytarib bo'lmaydi.</p>
        <form method="POST"
              action="{{ route('admin.documents.chunks.destroy', [$document, $chunk]) }}"
              onsubmit="return confirm('Chunkni o\'chirasizmi?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                O'chirish
            </button>
        </form>
    </div>
</div>

<script>
const ta = document.getElementById('content');
const counter = document.getElementById('char-count');
ta.addEventListener('input', () => {
    counter.textContent = ta.value.length + ' belgi';
});
</script>
@endsection
