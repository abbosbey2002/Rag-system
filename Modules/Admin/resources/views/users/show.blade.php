@extends('admin::layouts.app')
@section('title', $user->name)
@section('heading', $user->name ?: 'Foydalanuvchi #' . $user->id)

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    @if(auth('admin')->user()->isSuperAdmin())
    <a href="{{ route('admin.users.index') }}"
       class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-800">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
        Foydalanuvchilar
    </a>
    @else
    <a href="{{ route('admin.chats.index') }}"
       class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-800">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
        Chatlar
    </a>
    @endif
    @if(auth('admin')->user()->isSuperAdmin())
    <div class="flex gap-2">
        <a href="{{ route('admin.users.edit', $user) }}"
           class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Tahrirlash
        </a>
        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
              onsubmit="return confirm('Foydalanuvchi va barcha chatlari o\'chiriladi?')">
            @csrf @method('DELETE')
            <button type="submit"
                    class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
                O'chirish
            </button>
        </form>
    </div>
    @endif
</div>

{{-- Info cards --}}
<div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
    @foreach([
        ['label' => 'Telegram ID',  'value' => $user->telegram_id ?? '—'],
        ['label' => 'Email',        'value' => $user->email ?? '—'],
        ['label' => 'Chatlar',      'value' => $chats->total() . ' ta'],
        ['label' => 'Qo\'shilgan',  'value' => $user->created_at->format('d.m.Y')],
    ] as $c)
    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        <p class="text-xs text-gray-500">{{ $c['label'] }}</p>
        <p class="mt-1 text-sm font-medium text-gray-900 truncate">{{ $c['value'] }}</p>
    </div>
    @endforeach
</div>

{{-- Chats --}}
<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
        <h2 class="text-sm font-semibold text-gray-900">
            Chatlar
            <span class="ml-1 rounded-full bg-gray-100 px-2 py-0.5 text-xs font-normal text-gray-600">
                {{ $chats->total() }}
            </span>
        </h2>
    </div>
    <table class="min-w-full divide-y divide-gray-100">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">#</th>
                <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Xabarlar</th>
                <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Yaratilgan</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($chats as $chat)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 text-sm font-mono text-gray-500">{{ $chat->id }}</td>
                <td class="px-5 py-3 text-sm text-gray-700">{{ $chat->messages_count }} ta xabar</td>
                <td class="px-5 py-3 text-sm text-gray-500">{{ $chat->created_at->format('d.m.Y H:i') }}</td>
                <td class="px-5 py-3 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.chats.show', $chat) }}"
                           class="text-sm text-indigo-600 hover:text-indigo-800">Ko'rish</a>
                        @if(auth('admin')->user()->isSuperAdmin())
                        <form method="POST" action="{{ route('admin.chats.destroy', $chat) }}"
                              onsubmit="return confirm('Chatni o\'chirasizmi?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700">O'chirish</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-5 py-10 text-center text-gray-400 text-sm">Hali chat yo'q.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($chats->hasPages())
<div class="mt-4">{{ $chats->links() }}</div>
@endif
@endsection
