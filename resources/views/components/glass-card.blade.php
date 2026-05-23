@props(['title' => null, 'subtitle' => null])

<section {{ $attributes->merge(['class' => 'sd-card sd-card-hover p-6']) }}>
    @if ($title || $subtitle || isset($actions))
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                @if ($title)
                    <h3 class="text-lg font-black text-slate-950">{{ $title }}</h3>
                @endif
                @if ($subtitle)
                    <p class="mt-1 text-sm font-medium leading-6 text-slate-500">{{ $subtitle }}</p>
                @endif
            </div>
            @if (isset($actions))
                <div class="flex flex-wrap gap-2">{{ $actions }}</div>
            @endif
        </div>
    @endif

    {{ $slot }}
</section>
