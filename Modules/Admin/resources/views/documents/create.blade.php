@extends('admin::layouts.app')

@section('title', 'Hujjat yuklash')
@section('heading', 'Yangi hujjat yuklash')

@section('content')
<div class="max-w-2xl">
    <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="p-6">
            <form method="POST" action="{{ route('admin.documents.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="space-y-5">
                    {{-- Title --}}
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                            Sarlavha <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}"
                               placeholder="Masalan: Kompaniya FAQ"
                               class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm
                                      focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500
                                      @error('title') border-red-400 @enderror">
                        @error('title')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- File --}}
                    <div>
                        <label for="file" class="block text-sm font-medium text-gray-700 mb-1">
                            Fayl (TXT yoki PDF, max 10MB) <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center justify-center w-full">
                            <label for="file"
                                   class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed
                                          rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100
                                          @error('file') border-red-400 @else border-gray-300 @enderror">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-8 h-8 mb-2 text-gray-400" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                    </svg>
                                    <p class="text-sm text-gray-500">
                                        <span class="font-semibold text-indigo-600">Fayl tanlash</span>
                                        yoki sudrab tashlang
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">PDF, TXT (max. 10MB)</p>
                                </div>
                                <input id="file" name="file" type="file" accept=".txt,.pdf" class="hidden">
                            </label>
                        </div>
                        <p id="file-name" class="mt-1 text-xs text-gray-500 hidden"></p>
                        @error('file')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Info box --}}
                    <div class="rounded-lg bg-blue-50 border border-blue-100 p-4 text-sm text-blue-700">
                        Fayl yuklanganidan so'ng, matn avtomatik ravishda chunklarga bo'linadi va
                        OpenAI orqali embedding yaratiladi. Bu bir necha daqiqa olishi mumkin.
                    </div>
                </div>

                <div class="mt-6 flex items-center gap-3">
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5
                                   text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none
                                   focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                        </svg>
                        Yuklash
                    </button>
                    <a href="{{ route('admin.documents.index') }}"
                       class="text-sm text-gray-600 hover:text-gray-900">Bekor qilish</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('file').addEventListener('change', function () {
    const label = document.getElementById('file-name');
    if (this.files.length) {
        label.textContent = '✓ ' + this.files[0].name;
        label.classList.remove('hidden');
    }
});
</script>
@endsection
