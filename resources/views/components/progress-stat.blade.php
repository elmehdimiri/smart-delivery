@props([
    'label',
    'value' => 0,
    'tone' => 'indigo',
])

@php
    $bar = [
        'indigo' => 'bg-indigo-600',
        'emerald' => 'bg-emerald-500',
        'amber' => 'bg-amber-500',
        'purple' => 'bg-purple-600',
        'rose' => 'bg-rose-500',
        'sky' => 'bg-sky-500',
    ][$tone] ?? 'bg-indigo-600';
    $width = min(100, max(0, (float) $value));
@endphp

<div>
    @if ($label)
        <div class="flex items-center justify-between text-sm">
            <span class="font-bold text-slate-700">{{ $label }}</span>
            <span class="font-black text-slate-950">{{ round($width) }}%</span>
        </div>
    @endif
    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
        <div class="h-full rounded-full {{ $bar }} transition-all" style="width: {{ $width }}%"></div>
    </div>
</div>
