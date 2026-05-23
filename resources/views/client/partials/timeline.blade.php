@props(['status'])

@php
    $steps = [
        'en_attente' => ['Commande créée', 'Demande enregistrée'],
        'assignee' => ['Préparation', 'Livreur assigné'],
        'en_collecte' => ['Collecte', 'Colis en récupération'],
        'en_route' => ['En route', 'Suivi GPS actif'],
        'proche' => ['Proche destination', 'ETA affinée'],
        'livree' => ['Livrée', 'Réception confirmée'],
    ];
    $order = array_keys($steps);
    $normalized = $status === 'annulee' ? 'en_attente' : $status;
    $currentIndex = array_search($normalized, $order, true);
    if ($normalized === 'en_route') {
        $currentIndex = 3;
    }
    if ($normalized === 'livree') {
        $currentIndex = 5;
    }
    $currentIndex = $currentIndex === false ? 0 : $currentIndex;
@endphp

<div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
    @foreach ($steps as $key => [$title, $subtitle])
        @php($active = $loop->index <= $currentIndex)
        <div class="relative rounded-2xl border px-4 py-4 transition {{ $active ? 'border-indigo-200 bg-indigo-50 text-indigo-800 shadow-sm' : 'border-slate-200 bg-white text-slate-500' }}">
            <div class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-full {{ $active ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-400' }} text-xs font-black">{{ $loop->iteration }}</span>
                @if ($key === 'en_route' && $active)
                    <span class="sd-live-dot"></span>
                @endif
            </div>
            <p class="mt-3 text-sm font-black">{{ $title }}</p>
            <p class="mt-1 text-xs">{{ $subtitle }}</p>
        </div>
    @endforeach
</div>
