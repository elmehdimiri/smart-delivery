@props([
    'title',
    'meta' => null,
    'tone' => 'indigo',
])

@php
    $dot = [
        'indigo' => 'bg-indigo-500',
        'emerald' => 'bg-emerald-500',
        'amber' => 'bg-amber-500',
        'rose' => 'bg-rose-500',
        'purple' => 'bg-purple-500',
    ][$tone] ?? 'bg-indigo-500';
@endphp

<div class="flex gap-3 rounded-lg p-3 transition hover:bg-slate-50">
    <div class="mt-1 h-2.5 w-2.5 rounded-full {{ $dot }}"></div>
    <div>
        <p class="text-sm font-semibold text-slate-900">{{ $title }}</p>
        @if ($meta)
            <p class="mt-0.5 text-xs text-slate-500">{{ $meta }}</p>
        @endif
    </div>
</div>
