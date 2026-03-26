@extends('admin::layouts.app')
@section('title', 'Chat #' . $chat->id)
@section('heading', 'Chat')

@php
    use App\Models\Chat;
    $admin = auth('admin')->user();
@endphp

@section('content')
<div class="-mx-6 -mb-6 flex min-h-[calc(100vh-8.5rem)] flex-col bg-slate-100 lg:-mx-8 lg:-mb-8">
    {{-- Header strip --}}
    <div class="shrink-0 border-b border-slate-200/90 bg-white px-4 py-4 sm:px-6">
        <div class="mx-auto flex max-w-4xl flex-col gap-4">
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.chats.index', request()->except('page')) }}"
                   class="inline-flex items-center gap-1.5 text-sm text-slate-500 transition-colors hover:text-slate-800">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    Chatlar ro'yxati
                </a>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-violet-100 text-sm font-semibold text-violet-800">
                        {{ mb_substr($chat->user->name ?: '?', 0, 1) }}
                    </div>
                    <div class="min-w-0">
                        <a href="{{ route('admin.users.show', $chat->user) }}"
                           class="block truncate text-base font-semibold text-slate-900 hover:text-violet-700">
                            {{ $chat->user->name ?: 'Nomsiz' }}
                        </a>
                        <p class="truncate font-mono text-xs text-slate-500">{{ $chat->user->telegram_id ?? 'Telegram ID yo\'q' }}</p>
                    </div>
                </div>

                @if($admin->isOperator() && $chat->operator_id === null)
                    <form method="POST" action="{{ route('admin.chats.take', $chat) }}">
                        @csrf
                        <button type="submit" class="rounded-xl bg-violet-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-violet-500">
                            O'zimga biriktirish
                        </button>
                    </form>
                @endif
            </div>

            {{-- Controls (one calm bar) --}}
            <div class="flex flex-wrap items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/80 p-3">
                <form method="POST" action="{{ route('admin.chats.status', $chat) }}" class="flex items-center gap-2">
                    @csrf
                    <span class="text-xs font-medium text-slate-500">Holat</span>
                    <select name="status" onchange="this.form.submit()"
                            class="h-9 rounded-lg border border-slate-200 bg-white pl-2.5 pr-8 text-sm text-slate-800 focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-500/20">
                        <option value="{{ Chat::STATUS_OPEN }}" @selected($chat->status === Chat::STATUS_OPEN)>Ochiq</option>
                        <option value="{{ Chat::STATUS_PENDING }}" @selected($chat->status === Chat::STATUS_PENDING)>Kutilmoqda</option>
                        <option value="{{ Chat::STATUS_CLOSED }}" @selected($chat->status === Chat::STATUS_CLOSED)>Yopiq</option>
                    </select>
                </form>

                @if($admin->isSuperAdmin())
                    <div class="hidden h-6 w-px bg-slate-200 sm:block"></div>
                    <form method="POST" action="{{ route('admin.chats.assign', $chat) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        <span class="text-xs font-medium text-slate-500">Operator</span>
                        <select name="operator_id"
                                class="h-9 max-w-[200px] rounded-lg border border-slate-200 bg-white pl-2.5 pr-8 text-sm text-slate-800 focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-500/20">
                            <option value="">Tayinlanmagan</option>
                            @foreach($operators as $op)
                                <option value="{{ $op->id }}" @selected($chat->operator_id === $op->id)>{{ $op->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="h-9 rounded-lg bg-slate-900 px-3 text-sm font-medium text-white hover:bg-slate-800">
                            Saqlash
                        </button>
                    </form>
                @endif

                @if($admin->isSuperAdmin())
                    <div class="ml-auto flex flex-wrap items-center gap-2">
                        <form method="POST" action="{{ route('admin.chats.messages.destroyAll', $chat) }}"
                              onsubmit="return confirm('Barcha xabarlar o\'chiriladi?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-slate-500 hover:bg-white hover:text-amber-700">
                                Xabarlarni tozalash
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.chats.destroy', $chat) }}"
                              onsubmit="return confirm('Chatni o\'chirasizmi?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-slate-500 hover:bg-white hover:text-red-600">
                                Chatni o'chirish
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="shrink-0 border-b border-emerald-200/80 bg-emerald-50 px-4 py-2.5 text-center text-sm text-emerald-900 sm:px-6">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="shrink-0 border-b border-red-200/80 bg-red-50 px-4 py-2.5 text-center text-sm text-red-900 sm:px-6">
            {{ session('error') }}
        </div>
    @endif

    {{-- Thread --}}
    <div class="min-h-0 flex-1 overflow-y-auto px-4 py-6 sm:px-6">
        <div class="mx-auto max-w-3xl">
            @if($messages->currentPage() > 1)
                <div class="mb-6 flex justify-center">
                    <a href="{{ $messages->previousPageUrl() }}"
                       class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-600 shadow-sm hover:bg-slate-50">
                        Eski xabarlar
                    </a>
                </div>
            @endif

            <div class="space-y-4">
                @forelse($messages as $msg)
                    @php
                        $isUser = $msg->role === 'user';
                        $isAdminMsg = $msg->role === 'admin';
                        $isBot = $msg->role === 'assistant';
                    @endphp
                    <div class="group flex {{ $isUser ? 'justify-start' : 'justify-end' }}">
                        <div class="max-w-[min(100%,28rem)]">
                            <div class="@if($isUser) rounded-2xl rounded-tl-md border border-slate-200/90 bg-white text-slate-800 shadow-sm
                                        @elseif($isAdminMsg) rounded-2xl rounded-tr-md bg-violet-600 text-white shadow-sm
                                        @else rounded-2xl rounded-tr-md bg-slate-700 text-white shadow-sm @endif px-4 py-3">
                                <p class="text-[15px] leading-relaxed whitespace-pre-wrap break-words">{{ $msg->content }}</p>
                            </div>
                            <div class="mt-1.5 flex items-center gap-2 px-1 {{ $isUser ? '' : 'justify-end' }}">
                                <span class="text-[11px] text-slate-400">
                                    @if($isUser)
                                        Foydalanuvchi
                                    @elseif($isAdminMsg)
                                        Siz
                                    @else
                                        Bot
                                    @endif
                                    <span class="text-slate-300">·</span> {{ $msg->created_at->format('d.m · H:i') }}
                                </span>
                                <form method="POST" action="{{ route('admin.chats.messages.destroy', [$chat, $msg]) }}"
                                      class="opacity-0 transition-opacity group-hover:opacity-100"
                                      onsubmit="return confirm('O\'chirasizmi?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-[11px] text-slate-400 hover:text-red-500">o'chirish</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="py-20 text-center text-sm text-slate-400">Xabarlar yo'q</p>
                @endforelse
            </div>

            @if($messages->hasMorePages())
                <div class="mt-8 flex justify-center">
                    <a href="{{ $messages->nextPageUrl() }}"
                       class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-600 shadow-sm hover:bg-slate-50">
                        Yangi xabarlar
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Composer --}}
    <div class="shrink-0 border-t border-slate-200/90 bg-white px-4 py-4 shadow-[0_-8px_30px_rgba(15,23,42,0.06)] sm:px-6">
        <form method="POST" action="{{ route('admin.chats.reply', $chat) }}" class="mx-auto max-w-3xl">
            @csrf
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="min-w-0 flex-1">
                    <div class="mb-1.5 flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-slate-500">Javob yuborish</span>
                        @if(!$chat->user->telegram_id)
                            <span class="text-xs text-amber-600">Telegram ID yo'q</span>
                        @endif
                    </div>
                    @error('content')
                        <p class="mb-2 text-xs text-red-600">{{ $errors->first('content') }}</p>
                    @enderror
                    <textarea name="content" rows="2" required
                              placeholder="Xabar matni…"
                              class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20">{{ old('content') }}</textarea>
                </div>
                <button type="submit"
                        class="h-11 shrink-0 rounded-xl bg-violet-600 px-6 text-sm font-semibold text-white hover:bg-violet-500 sm:self-stretch sm:h-auto sm:py-3">
                    Yuborish
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
