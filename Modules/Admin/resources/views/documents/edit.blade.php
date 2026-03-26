@extends('admin::layouts.app')

@section('title', 'Hujjatni tahrirlash')
@section('heading', 'Hujjatni tahrirlash')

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

<div class="max-w-4xl">
    <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-6 py-4">
            <p class="text-xs text-gray-500">
                ⚠️ Contentni o'zgartirsangiz, eski chunklar yangilanmaydi.
                Saqlash tugmasi faqat matnni yangilaydi.
                Embeddingni yangilash uchun "Qayta embed" tugmasini ishlating.
            </p>
        </div>
        <div class="p-6">
            <form method="POST" action="{{ route('admin.documents.update', $document) }}">
                @csrf
                @method('PUT')

                <div class="space-y-5">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Sarlavha</label>
                        <input type="text" id="title" name="title"
                               value="{{ old('title', $document->title) }}"
                               class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                                      focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500
                                      @error('title') border-red-400 @enderror">
                        @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-1">
                            Matn <span class="text-gray-400 font-normal">({{ number_format(strlen($document->content)) }} belgi)</span>
                        </label>
                        <textarea id="content" name="content" rows="20"
                                  class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm font-mono
                                         focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500
                                         @error('content') border-red-400 @enderror">{{ old('content', $document->content) }}</textarea>
                        @error('content')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="mt-6 flex items-center gap-3">
                    <button type="submit"
                            class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                        Saqlash
                    </button>
                    <a href="{{ route('admin.documents.show', $document) }}"
                       class="text-sm text-gray-600 hover:text-gray-900">Bekor qilish</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Re-embed --}}
    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-5">
        <h3 class="text-sm font-semibold text-amber-900 mb-1">Embeddingni qayta yaratish</h3>
        <p class="text-xs text-amber-700 mb-3">
            Matnni tahrirlagan bo'lsangiz, chunklar va vektorlarni qayta yaratish kerak.
            Eski barcha chunklar o'chirilib, yangilari yaratiladi.
        </p>
        <form method="POST" action="{{ route('admin.documents.reembed', $document) }}"
              onsubmit="return confirm('Barcha chunklar o\'chiriladi va qayta yaratiladi. Davom etasizmi?')">
            @csrf
            <button type="submit"
                    class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-medium text-white hover:bg-amber-700">
                Qayta embed qilish
            </button>
        </form>
    </div>
</div>
@endsection
