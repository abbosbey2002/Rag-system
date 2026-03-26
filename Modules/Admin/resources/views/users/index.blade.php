@extends('admin::layouts.app')
@section('title', 'Foydalanuvchilar')
@section('heading', 'Foydalanuvchilar')

@section('content')
{{-- Search --}}
<form method="GET" class="mb-5 flex gap-2">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Ism yoki Telegram ID..."
           class="block w-72 rounded-lg border border-gray-300 px-3 py-2 text-sm
                  focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
    <button type="submit"
            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
        Qidirish
    </button>
    @if(request('search'))
        <a href="{{ route('admin.users.index') }}"
           class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-500 hover:bg-gray-50">
            Tozalash
        </a>
    @endif
    <span class="ml-auto text-sm text-gray-500 self-center">Jami: {{ $users->total() }} ta</span>
</form>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Foydalanuvchi</th>
                <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Telegram ID</th>
                <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Chatlar</th>
                <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Xabarlar</th>
                <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Qo'shilgan</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-4">
                    <a href="{{ route('admin.users.show', $user) }}"
                       class="font-medium text-indigo-600 hover:text-indigo-800">
                        {{ $user->name ?: '—' }}
                    </a>
                </td>
                <td class="px-5 py-4 text-sm text-gray-500 font-mono">
                    {{ $user->telegram_id ?? '—' }}
                </td>
                <td class="px-5 py-4 text-sm text-gray-700">{{ $user->chats_count }}</td>
                <td class="px-5 py-4 text-sm text-gray-700">{{ $user->messages_count ?? 0 }}</td>
                <td class="px-5 py-4 text-sm text-gray-500">{{ $user->created_at->format('d.m.Y') }}</td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.users.edit', $user) }}"
                           class="text-sm text-gray-500 hover:text-indigo-600">Tahrirlash</a>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('Foydalanuvchi va barcha chatlari o\'chiriladi?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700">O'chirish</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-12 text-center text-gray-400">Foydalanuvchilar topilmadi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($users->hasPages())
<div class="mt-4">{{ $users->links() }}</div>
@endif
@endsection
