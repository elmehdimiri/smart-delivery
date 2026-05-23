@props([
    'title',
    'subtitle' => null,
    'badge' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between']) }}>
    <div>
        @if ($badge)
            <p class="mb-2 inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-black text-indigo-700 ring-1 ring-indigo-100">
                <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                {{ $badge }}
            </p>
        @endif
        <h2 class="text-2xl font-black tracking-tight text-slate-950">{{ $title }}</h2>
        @if ($subtitle)
            <p class="mt-1 max-w-3xl text-sm font-medium leading-6 text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>
    @if (isset($actions))
        <div class="flex flex-wrap gap-2">{{ $actions }}</div>
    @endif
</div>
