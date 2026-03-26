@extends('admin::layouts.app')

@section('title', 'Hujjatlar')
@section('heading', 'Hujjatlar')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">Jami {{ $documents->total() }} ta hujjat</p>
    <a href="{{ route('admin.documents.create') }}"
       class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Yangi hujjat
    </a>
</div>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Sarlavha</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Fayl</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Chunklar</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Yuklangan</th>
                <th class="px-6 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($documents as $doc)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <a href="{{ route('admin.documents.show', $doc) }}"
                       class="font-medium text-indigo-600 hover:text-indigo-800">
                        {{ $doc->title }}
                    </a>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $doc->original_filename ?? '—' }}</td>
                <td class="px-6 py-4">
                    @if($doc->chunks_count > 0)
                        <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-700">
                            {{ $doc->chunks_count }} chunk
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-yellow-50 px-2.5 py-0.5 text-xs font-medium text-yellow-700">
                            Jarayonda...
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $doc->created_at->format('d.m.Y H:i') }}</td>
                <td class="px-6 py-4 text-right">
                    <form method="POST" action="{{ route('admin.documents.destroy', $doc) }}"
                          onsubmit="return confirm('Haqiqatan o\'chirmoqchimisiz?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-sm text-red-600 hover:text-red-800 font-medium">
                            O'chirish
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                    Hali hech qanday hujjat yuklanmagan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($documents->hasPages())
<div class="mt-4">{{ $documents->links() }}</div>
@endif
@endsection
