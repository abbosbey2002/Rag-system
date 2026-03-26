@extends('admin::layouts.app')
@section('title', 'Chatlar')
@section('heading', 'Chatlar')

@section('content')
@php
    use App\Models\Chat;
    $tab = function (string $status) {
        $q = request()->except(['page', 'status']);
        if ($status !== 'all') {
            $q['status'] = $status;
        }

        return route('admin.chats.index', $q);
    };
@endphp

<div class="rounded-2xl border border-slate-200/90 bg-white shadow-sm">
    <div class="border-b border-slate-100 p-4 sm:p-5">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="inline-flex flex-wrap gap-1 rounded-xl bg-slate-100 p-1">
                @foreach([
                    'all' => 'Barchasi',
                    Chat::STATUS_OPEN => 'Ochiq',
                    Chat::STATUS_PENDING => 'Kutilmoqda',
                    Chat::STATUS_CLOSED => 'Yopiq',
                ] as $st => $label)
                    @php $active = ($st === 'all' && !request('status')) || request('status') === $st; @endphp
                    <a href="{{ $tab($st) }}"
                       class="rounded-lg px-3.5 py-1.5 text-sm font-medium transition-all
                              {{ $active ? 'bg-white text-slate-900 shadow-sm ring-1 ring-slate-200/80' : 'text-slate-600 hover:text-slate-900' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                @if(request()->boolean('mine'))
                    <input type="hidden" name="mine" value="1">
                @endif
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <input type="search" name="search" value="{{ request('search') }}"
                       placeholder="Qidiruv…"
                       class="h-10 w-full min-w-[200px] rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20 sm:max-w-xs">
                <select name="sort" onchange="this.form.submit()"
                        class="h-10 rounded-xl border border-slate-200 bg-white px-3 text-sm text-slate-700 focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-500/20">
                    <option value="activity" @selected($sort === 'activity')>Oxirgi faollik</option>
                    <option value="created" @selected($sort === 'created')>Yaratilgan sana</option>
                    <option value="messages" @selected($sort === 'messages')>Xabarlar soni</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="h-10 rounded-xl bg-slate-900 px-4 text-sm font-medium text-white hover:bg-slate-800">
                        Qo'llash
                    </button>
                    @if(request()->hasAny(['search', 'sort', 'status', 'mine']))
                        <a href="{{ route('admin.chats.index') }}"
                           class="inline-flex h-10 items-center rounded-xl border border-slate-200 px-4 text-sm text-slate-600 hover:bg-slate-50">
                            Tozalash
                        </a>
                    @endif
                </div>
            </form>
        </div>
        <p class="mt-3 text-sm text-slate-500">Jami <span class="font-medium text-slate-700">{{ $chats->total() }}</span> ta chat</p>
    </div>

    @php
        $statusDot = fn (string $status) => match ($status) {
            Chat::STATUS_OPEN => 'bg-emerald-500',
            Chat::STATUS_PENDING => 'bg-amber-400',
            Chat::STATUS_CLOSED => 'bg-slate-300',
            default => 'bg-slate-300',
        };
        $statusLabel = fn (string $status) => match ($status) {
            Chat::STATUS_OPEN => 'Ochiq',
            Chat::STATUS_PENDING => 'Kutilmoqda',
            Chat::STATUS_CLOSED => 'Yopiq',
            default => $status,
        };
    @endphp

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/80 text-slate-500">
                    <th class="whitespace-nowrap px-5 py-3 font-medium">Holat</th>
                    <th class="whitespace-nowrap px-5 py-3 font-medium">Foydalanuvchi</th>
                    <th class="whitespace-nowrap px-5 py-3 font-medium">Operator</th>
                    <th class="whitespace-nowrap px-5 py-3 font-medium">Xabarlar</th>
                    <th class="whitespace-nowrap px-5 py-3 font-medium">Yangilangan</th>
                    @if(auth('admin')->user()->isSuperAdmin())
                        <th class="whitespace-nowrap px-5 py-3 font-medium">Tayinlash</th>
                    @endif
                    <th class="px-5 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($chats as $chat)
                    <tr class="transition-colors hover:bg-slate-50/60">
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center gap-2 text-slate-700">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $statusDot($chat->status) }}"></span>
                                {{ $statusLabel($chat->status) }}
                            </span>
                        </td>
                        <td class="max-w-[200px] px-5 py-3.5">
                            <a href="{{ route('admin.chats.show', $chat) }}" class="font-medium text-slate-900 hover:text-violet-700">
                                {{ $chat->user->name ?: '—' }}
                            </a>
                            <p class="mt-0.5 truncate font-mono text-xs text-slate-400">{{ $chat->user->telegram_id ?? '—' }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">
                            {{ $chat->operator?->name ?? '—' }}
                        </td>
                        <td class="px-5 py-3.5 tabular-nums text-slate-600">
                            {{ $chat->messages_count }}
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">
                            {{ $chat->updated_at->format('d.m.Y H:i') }}
                        </td>
                        @if(auth('admin')->user()->isSuperAdmin())
                            <td class="px-5 py-3.5">
                                <form method="POST" action="{{ route('admin.chats.assign', $chat) }}" class="flex items-center gap-2">
                                    @csrf
                                    <select name="operator_id"
                                            class="h-9 max-w-[140px] rounded-lg border border-slate-200 bg-white pl-2.5 pr-8 text-xs text-slate-700 focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-500/20">
                                        <option value="">Bo'sh</option>
                                        @foreach($operators as $op)
                                            <option value="{{ $op->id }}" @selected($chat->operator_id === $op->id)>{{ $op->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="text-xs font-medium text-violet-700 hover:text-violet-900">Saqlash</button>
                                </form>
                            </td>
                        @endif
                        <td class="whitespace-nowrap px-5 py-3.5 text-right">
                            <a href="{{ route('admin.chats.show', $chat) }}" class="text-sm font-medium text-violet-700 hover:text-violet-900">Ochish</a>
                            @if(auth('admin')->user()->isSuperAdmin())
                                <form method="POST" action="{{ route('admin.chats.destroy', $chat) }}" class="ml-3 inline"
                                      onsubmit="return confirm('Chatni o\'chirasizmi?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm text-slate-400 hover:text-red-600">O'chirish</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth('admin')->user()->isSuperAdmin() ? 7 : 6 }}" class="px-5 py-16 text-center text-slate-400">
                            Chatlar topilmadi
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($chats->hasPages())
    <div class="mt-6">{{ $chats->links() }}</div>
@endif
@endsection
