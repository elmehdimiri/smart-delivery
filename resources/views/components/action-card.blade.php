@props([
    'href',
    'title',
    'description' => null,
    'tone' => 'indigo',
    'icon' => '→',
])

@php
    $tones = [
        'indigo' => 'bg-indigo-50 text-indigo-700 ring-indigo-100',
        'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-100',
        'sky' => 'bg-sky-50 text-sky-700 ring-sky-100',
        'rose' => 'bg-rose-50 text-rose-700 ring-rose-100',
    ];
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'sd-card sd-card-hover block p-5']) }}>
    <span class="flex h-11 w-11 items-center justify-center rounded-2xl {{ $tones[$tone] ?? $tones['indigo'] }} text-sm font-black ring-1">{{ $icon }}</span>
    <h3 class="mt-4 font-black text-slate-950">{{ $title }}</h3>
    @if ($description)
        <p class="mt-2 text-sm leading-6 text-slate-500">{{ $description }}</p>
    @endif
</a>
