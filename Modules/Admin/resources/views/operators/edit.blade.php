@extends('admin::layouts.app')
@section('title', 'Operator tahriri')
@section('heading', 'Operator tahriri')

@section('content')
<div class="max-w-lg rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('admin.operators.update', $operator) }}" class="space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="text-sm font-medium text-slate-700">Ism</label>
            <input type="text" name="name" value="{{ old('name', $operator->name) }}" required
                   class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/30 px-3.5 py-2.5 text-sm focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20">
            @error('name')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="text-sm font-medium text-slate-700">Email</label>
            <input type="email" name="email" value="{{ old('email', $operator->email) }}" required autocomplete="username"
                   class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/30 px-3.5 py-2.5 text-sm focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20">
            @error('email')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="text-sm font-medium text-slate-700">Yangi parol (ixtiyoriy)</label>
            <input type="password" name="password" autocomplete="new-password"
                   class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/30 px-3.5 py-2.5 text-sm focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20">
            @error('password')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="text-sm font-medium text-slate-700">Parol tasdiq</label>
            <input type="password" name="password_confirmation" autocomplete="new-password"
                   class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/30 px-3.5 py-2.5 text-sm focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20">
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-xl bg-violet-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-500">Saqlash</button>
            <a href="{{ route('admin.operators.index') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Orqaga</a>
        </div>
    </form>
</div>
@endsection
