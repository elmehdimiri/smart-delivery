@props([
    'title' => 'Aucune donnée',
    'message' => 'Les informations apparaitront ici des quelles seront disponibles.',
    'icon' => '—',
])

<div {{ $attributes->merge(['class' => 'rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center']) }}>
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-lg font-bold text-slate-500">{{ $icon }}</div>
    <h3 class="mt-4 text-base font-semibold text-slate-950">{{ $title }}</h3>
    <p class="mt-2 text-sm text-slate-500">{{ $message }}</p>
    @if (isset($actions))
        <div class="mt-5 flex justify-center gap-2">{{ $actions }}</div>
    @endif
</div>
