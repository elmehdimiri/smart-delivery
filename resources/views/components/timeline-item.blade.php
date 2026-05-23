@props([
    'title',
    'meta' => null,
    'active' => false,
    'done' => false,
])

<div {{ $attributes->merge(['class' => 'relative flex gap-3']) }}>
    <div class="flex flex-col items-center">
        <span class="flex h-8 w-8 items-center justify-center rounded-full ring-4 {{ $done || $active ? 'bg-indigo-600 text-white ring-indigo-100' : 'bg-white text-slate-400 ring-slate-100' }}">
            <span class="h-2 w-2 rounded-full {{ $active ? 'animate-pulse bg-white' : ($done ? 'bg-white' : 'bg-slate-300') }}"></span>
        </span>
        <span class="mt-2 h-full w-px bg-slate-200"></span>
    </div>
    <div class="pb-5">
        <p class="text-sm font-black {{ $done || $active ? 'text-slate-950' : 'text-slate-500' }}">{{ $title }}</p>
        @if ($meta)
            <p class="mt-1 text-xs font-semibold text-slate-500">{{ $meta }}</p>
        @endif
    </div>
</div>
