@props([
    'title',
    'subtitle' => null,
    'badge' => 'Plateforme active',
    'role' => 'admin',
])

@php
    $gradient = [
        'admin' => 'sd-gradient-admin',
        'entreprise' => 'sd-gradient-entreprise',
        'livreur' => 'sd-gradient-livreur',
        'client' => 'sd-gradient-client',
    ][$role] ?? 'sd-gradient-admin';
@endphp

<section {{ $attributes->merge(['class' => 'sd-fade-in relative overflow-hidden rounded-[2rem] '.$gradient.' p-6 text-white shadow-2xl shadow-slate-300/70 sm:p-8']) }}>
    <div class="pointer-events-none absolute -right-16 -top-20 h-56 w-56 rounded-full bg-white/15 blur-3xl"></div>
    <div class="pointer-events-none absolute bottom-0 left-1/3 h-24 w-72 rounded-full bg-cyan-300/10 blur-3xl"></div>
    <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(120deg,rgba(255,255,255,0.16),transparent_28%,transparent_72%,rgba(255,255,255,0.08))]"></div>

    <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
        <div class="max-w-3xl">
            @if ($badge)
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-black text-white ring-1 ring-white/15 backdrop-blur">
                    <span class="sd-live-dot"></span>
                    {{ $badge }}
                </span>
            @endif
            <h1 class="mt-5 text-3xl font-black tracking-tight text-white sm:text-5xl">{{ $title }}</h1>
            @if ($subtitle)
                <p class="mt-4 max-w-2xl text-sm font-medium leading-7 text-white/80 sm:text-base">{{ $subtitle }}</p>
            @endif
        </div>
        @if (isset($actions))
            <div class="flex flex-wrap gap-2">{{ $actions }}</div>
        @endif
    </div>
</section>
