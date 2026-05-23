@props(['status', 'pulse' => false])

@php
    $labels = [
        'en_attente' => 'En attente',
        'assignee' => 'Assignée',
        'en_collecte' => 'En collecte',
        'en_route' => 'En route',
        'livree' => 'Livrée',
        'annulee' => 'Annulée',
        'collecte' => 'Collecté',
        'livre' => 'Livré',
        'disponible' => 'Disponible',
        'occupe' => 'Occupé',
        'inactif' => 'Inactif',
        'admin' => 'Admin',
        'entreprise' => 'Entreprise',
        'livreur' => 'Livreur',
        'client' => 'Client',
    ];

    $classes = [
        'en_attente' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'assignee' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'en_collecte' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'en_route' => 'bg-purple-50 text-purple-700 ring-purple-200',
        'livree' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'annulee' => 'bg-rose-50 text-rose-700 ring-rose-200',
        'collecte' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'livre' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'disponible' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'occupe' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'inactif' => 'bg-slate-100 text-slate-600 ring-slate-200',
        'admin' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
        'entreprise' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'livreur' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'client' => 'bg-orange-50 text-orange-700 ring-orange-200',
    ];

    $dots = [
        'en_attente' => 'bg-slate-400',
        'assignee' => 'bg-blue-500',
        'en_collecte' => 'bg-amber-500',
        'en_route' => 'bg-purple-500',
        'livree' => 'bg-emerald-500',
        'annulee' => 'bg-rose-500',
        'collecte' => 'bg-amber-500',
        'livre' => 'bg-emerald-500',
        'disponible' => 'bg-emerald-500',
        'occupe' => 'bg-amber-500',
        'inactif' => 'bg-slate-400',
        'admin' => 'bg-indigo-500',
        'entreprise' => 'bg-emerald-500',
        'livreur' => 'bg-amber-500',
        'client' => 'bg-orange-500',
    ];

    $badgeClass = $classes[$status] ?? 'bg-slate-100 text-slate-700 ring-slate-200';
    $dotClass = $dots[$status] ?? 'bg-slate-400';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-black ring-1 ring-inset transition '.$badgeClass]) }}>
    @if ($pulse)
        <span class="sd-live-dot"></span>
    @else
        <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}"></span>
    @endif
    {{ $labels[$status] ?? $status }}
</span>
