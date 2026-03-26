@extends('admin::layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

    @foreach([
        ['label' => 'Hujjatlar',    'value' => $stats['documents'], 'color' => 'indigo'],
        ['label' => 'Chunklar',     'value' => $stats['chunks'],    'color' => 'violet'],
        ['label' => 'Foydalanuvchilar', 'value' => $stats['users'], 'color' => 'sky'],
        ['label' => 'Xabarlar',     'value' => $stats['messages'], 'color' => 'emerald'],
    ] as $card)
    <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100">
        <div class="p-5">
            <p class="text-sm font-medium text-gray-500">{{ $card['label'] }}</p>
            <p class="mt-1 text-3xl font-bold text-gray-900">{{ number_format($card['value']) }}</p>
        </div>
        <div class="h-1 bg-{{ $card['color'] }}-500"></div>
    </div>
    @endforeach

</div>

<div class="mt-8">
    <div class="rounded-xl bg-white shadow-sm border border-gray-100 p-6">
        <h2 class="text-base font-semibold text-gray-900 mb-4">Tezkor havolalar</h2>
        <div class="flex gap-3">
            <a href="{{ route('admin.documents.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Hujjat yuklash
            </a>
            <a href="{{ route('admin.documents.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Barcha hujjatlar
            </a>
        </div>
    </div>
</div>
@endsection
