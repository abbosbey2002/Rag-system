@extends('admin::layouts.app')

@section('title', 'Chunk qo\'shish')
@section('heading', '«' . $document->title . '» — Yangi chunk')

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

<div class="max-w-3xl">
    <div class="rounded-xl border border-gray-200 bg-white shadow-sm p-6">
        <p class="text-xs text-gray-500 mb-5 p-3 bg-blue-50 rounded-lg border border-blue-100">
            Chunk qo'shilgandan so'ng avtomatik ravishda OpenAI orqali embedding yaratiladi.
            Chunk hajmi 200–1000 belgi orasida bo'lishi tavsiya etiladi.
        </p>

        <form method="POST" action="{{ route('admin.documents.chunks.store', $document) }}">
            @csrf

            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">
                    Matn <span class="text-red-500">*</span>
                </label>
                <textarea id="content" name="content" rows="10" autofocus
                          placeholder="Chunk matni shu yerga kiriting..."
                          class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                                 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500
                                 @error('content') border-red-400 @enderror">{{ old('content') }}</textarea>
                @error('content')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-400" id="char-count">0 belgi</p>
            </div>

            <div class="mt-5 flex items-center gap-3">
                <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                    Saqlash va embed qilish
                </button>
                <a href="{{ route('admin.documents.show', $document) }}"
                   class="text-sm text-gray-600 hover:text-gray-900">Bekor qilish</a>
            </div>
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
