@extends('admin::layouts.app')
@section('title', 'Tahrirlash')
@section('heading', 'Foydalanuvchini tahrirlash')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.users.show', $user) }}"
       class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-800">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
        Orqaga
    </a>
</div>

<div class="max-w-lg">
    <div class="rounded-xl border border-gray-200 bg-white shadow-sm p-6">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf @method('PUT')

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ism</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                           class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                                  focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500
                                  @error('name') border-red-400 @enderror">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telegram ID</label>
                    <input type="text" name="telegram_id" value="{{ old('telegram_id', $user->telegram_id) }}"
                           placeholder="123456789"
                           class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm font-mono
                                  focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500
                                  @error('telegram_id') border-red-400 @enderror">
                    @error('telegram_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                    Saqlash
                </button>
                <a href="{{ route('admin.users.show', $user) }}"
                   class="text-sm text-gray-600 hover:text-gray-900">Bekor qilish</a>
            </div>
        </form>
    </div>
</div>
@endsection
