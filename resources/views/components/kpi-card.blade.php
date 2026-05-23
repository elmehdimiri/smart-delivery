@props([
    'label',
    'value',
    'hint' => null,
    'tone' => 'indigo',
    'icon' => '•',
    'trend' => null,
])

@php
    $tones = [
        'indigo' => ['icon' => 'from-indigo-600 to-violet-600 text-white shadow-indigo-200', 'bar' => 'from-indigo-500 to-violet-500', 'chip' => 'bg-indigo-50 text-indigo-700 ring-indigo-100'],
        'emerald' => ['icon' => 'from-emerald-500 to-teal-600 text-white shadow-emerald-200', 'bar' => 'from-emerald-500 to-teal-500', 'chip' => 'bg-emerald-50 text-emerald-700 ring-emerald-100'],
        'amber' => ['icon' => 'from-amber-400 to-orange-500 text-white shadow-amber-200', 'bar' => 'from-amber-400 to-orange-500', 'chip' => 'bg-amber-50 text-amber-800 ring-amber-100'],
        'rose' => ['icon' => 'from-rose-500 to-red-600 text-white shadow-rose-200', 'bar' => 'from-rose-500 to-red-500', 'chip' => 'bg-rose-50 text-rose-700 ring-rose-100'],
        'sky' => ['icon' => 'from-sky-500 to-blue-600 text-white shadow-sky-200', 'bar' => 'from-sky-500 to-blue-500', 'chip' => 'bg-sky-50 text-sky-700 ring-sky-100'],
        'slate' => ['icon' => 'from-slate-700 to-slate-950 text-white shadow-slate-200', 'bar' => 'from-slate-500 to-slate-900', 'chip' => 'bg-slate-50 text-slate-700 ring-slate-100'],
        'purple' => ['icon' => 'from-purple-500 to-fuchsia-600 text-white shadow-purple-200', 'bar' => 'from-purple-500 to-fuchsia-500', 'chip' => 'bg-purple-50 text-purple-700 ring-purple-100'],
    ];

    $toneClass = $tones[$tone] ?? $tones['indigo'];
@endphp

<div {{ $attributes->merge(['class' => 'sd-kpi group']) }}>
    <div class="pointer-events-none absolute -right-8 -top-8 h-24 w-24 rounded-full bg-gradient-to-br {{ $toneClass['bar'] }} opacity-10 blur-2xl transition group-hover:opacity-20"></div>

    <div class="relative flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-bold text-slate-500">{{ $label }}</p>
            <p class="mt-3 text-3xl font-black tracking-tight text-slate-950" x-data="{ value: 0, target: @js((float) $value) }" x-init="let i = setInterval(() => { value += Math.max(1, Math.ceil(target / 24)); if (value >= target) { value = target; clearInterval(i); } }, 18)">
                <span x-text="Number.isInteger(target) ? value : target">{{ $value }}</span>
            </p>
        </div>

        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $toneClass['icon'] }} shadow-lg">
            <span class="text-lg font-black">{{ $icon }}</span>
        </div>
    </div>

    <div class="relative mt-5 flex items-center justify-between gap-3">
        @if ($hint)
            <p class="text-xs font-semibold text-slate-500">{{ $hint }}</p>
        @else
            <span></span>
        @endif

        @if ($trend)
            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-black ring-1 {{ $toneClass['chip'] }}">{{ $trend }}</span>
        @endif
    </div>
</div>
