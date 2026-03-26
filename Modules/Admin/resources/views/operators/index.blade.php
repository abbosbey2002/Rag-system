@extends('admin::layouts.app')
@section('title', 'Operatorlar')
@section('heading', 'Operatorlar')

@section('content')
<div class="mb-6 flex justify-end">
    <a href="{{ route('admin.operators.create') }}"
       class="inline-flex h-10 items-center rounded-xl bg-violet-600 px-4 text-sm font-semibold text-white shadow-sm hover:bg-violet-500">
        Yangi operator
    </a>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-slate-100 bg-slate-50/80 text-slate-500">
            <tr>
                <th class="px-5 py-3 font-medium">Ism</th>
                <th class="px-5 py-3 font-medium">Email</th>
                <th class="px-5 py-3 font-medium">Chatlar</th>
                <th class="px-5 py-3 font-medium"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($operators as $op)
                <tr class="transition-colors hover:bg-slate-50/60">
                    <td class="px-5 py-4 font-medium text-slate-900">{{ $op->name }}</td>
                    <td class="px-5 py-4 text-slate-600">{{ $op->email }}</td>
                    <td class="px-5 py-4 tabular-nums text-slate-600">{{ $op->assigned_chats_count }}</td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('admin.operators.edit', $op) }}" class="font-medium text-violet-700 hover:text-violet-900">Tahrirlash</a>
                        @if($op->id !== auth('admin')->id())
                            <form method="POST" action="{{ route('admin.operators.destroy', $op) }}" class="ml-4 inline"
                                  onsubmit="return confirm('Operatorni o\'chirasizmi?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-slate-400 hover:text-red-600">O'chirish</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-5 py-16 text-center text-slate-400">Operatorlar yo'q</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($operators->hasPages())
    <div class="mt-6">{{ $operators->links() }}</div>
@endif
@endsection
