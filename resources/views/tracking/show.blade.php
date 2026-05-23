<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $colis->code_suivi }} - {{ config('app.name', 'Smart Delivery') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[radial-gradient(circle_at_top_left,#eef2ff,transparent_32rem),linear-gradient(180deg,#f8fafc,#eef2f7)] font-sans antialiased">
        @php
            $steps = ['en_attente' => 'En attente', 'assignee' => 'Assignée', 'en_collecte' => 'En collecte', 'en_route' => 'En route', 'livree' => 'Livrée'];
            $currentIndex = array_search($livraison->statut, array_keys($steps), true);
            $progress = $currentIndex === false ? 0 : round((($currentIndex + 1) / count($steps)) * 100);
        @endphp

        <main class="px-4 py-10">
            <div class="mx-auto max-w-6xl space-y-6">
                <div class="overflow-hidden rounded-2xl border border-white/70 bg-white/90 shadow-xl shadow-slate-200/70">
                    <div class="bg-gradient-to-r from-slate-950 via-indigo-950 to-slate-900 p-6 text-white sm:p-8">
                        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                            <div>
                                <a href="{{ route('tracking.form') }}" class="text-sm font-semibold text-indigo-200 hover:text-white">{{ __('Nouvelle recherche') }}</a>
                                <h1 class="mt-4 text-3xl font-black tracking-tight sm:text-4xl">{{ __('Suivi colis') }}</h1>
                                <p class="mt-2 text-sm text-indigo-100">{{ __('Code') }}: <span class="font-bold text-white">{{ $colis->code_suivi }}</span></p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <x-status-badge :status="$colis->statut" :pulse="$livraison->statut === 'en_route'" />
                                <span class="inline-flex rounded-full {{ $livraison->retard_predit ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }} px-3 py-1 text-xs font-semibold">
                                    {{ __('Risque') }}: {{ $livraison->delay_risk_level ?? 'faible' }}
                                </span>
                                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white ring-1 ring-white/20">
                                    <span class="sd-live-dot"></span>{{ __('Suivi live') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        <div class="grid gap-4 md:grid-cols-3">
                            <div class="rounded-xl bg-indigo-50 p-5 ring-1 ring-indigo-100">
                                <p class="text-sm font-medium text-indigo-700">{{ __('Arrivee estimee') }}</p>
                                <p class="mt-2 text-xl font-bold text-slate-950">{{ $livraison->eta?->format('d/m/Y H:i') ?? '-' }}</p>
                            </div>
                            <div class="rounded-xl bg-white p-5 ring-1 ring-slate-200">
                                <p class="text-sm font-medium text-slate-500">{{ __('Temps restant') }}</p>
                                <p class="mt-2 text-xl font-bold text-slate-950">{{ $livraison->temps_restant ? $livraison->temps_restant.' min' : '-' }}</p>
                            </div>
                            <div class="rounded-xl bg-white p-5 ring-1 ring-slate-200">
                                <p class="text-sm font-medium text-slate-500">{{ __('Distance estimee') }}</p>
                                <p class="mt-2 text-xl font-bold text-slate-950">{{ $livraison->distance_restante ? $livraison->distance_restante.' km' : '-' }}</p>
                            </div>
                        </div>

                        <div class="mt-8">
                            <div class="flex justify-between text-xs font-semibold text-slate-500">
                                <span>{{ __('Progression') }}</span>
                                <span>{{ $progress }}%</span>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-emerald-500 transition-all" style="width: {{ $progress }}%"></div>
                            </div>
                            <div class="mt-4 grid gap-3 sm:grid-cols-5">
                                @foreach ($steps as $status => $label)
                                    @php $index = array_search($status, array_keys($steps), true); @endphp
                                    <div class="rounded-xl border px-4 py-3 text-sm font-semibold {{ $currentIndex !== false && $index <= $currentIndex ? 'border-indigo-200 bg-indigo-50 text-indigo-700' : 'border-slate-200 bg-white text-slate-500' }}">{{ $label }}</div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <x-delivery-map :livraison="$livraison" :latest-position="$latestPosition" :poll-url="route('tracking.latest', $colis->code_suivi)" :title="__('Carte live de suivi')" />

                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="sd-panel p-6 lg:col-span-2">
                        <h2 class="text-lg font-bold text-slate-950">{{ __('Details du colis') }}</h2>
                        <dl class="mt-6 grid gap-5 sm:grid-cols-2">
                            <div><dt class="text-sm text-slate-500">{{ __('Statut colis') }}</dt><dd class="mt-1 font-semibold text-slate-950">{{ $colis->statut }}</dd></div>
                            <div><dt class="text-sm text-slate-500">{{ __('Statut livraison') }}</dt><dd class="mt-1 font-semibold text-slate-950">{{ $livraison->statut }}</dd></div>
                            <div><dt class="text-sm text-slate-500">{{ __('Entreprise') }}</dt><dd class="mt-1 font-semibold text-slate-950">{{ $livraison->entreprise->nom_entreprise }}</dd></div>
                            <div><dt class="text-sm text-slate-500">{{ __('Point collecte') }}</dt><dd class="mt-1 font-semibold text-slate-950">{{ $livraison->pointCollecte?->nom ?? '-' }}</dd></div>
                        </dl>
                    </div>

                    <div class="sd-panel p-6">
                        <h2 class="text-lg font-bold text-slate-950">{{ __('Derniere position') }}</h2>
                        @if ($latestPosition)
                            <p class="mt-5 text-sm font-bold text-slate-950">{{ $latestPosition->latitude }}, {{ $latestPosition->longitude }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $latestPosition->recorded_at?->format('d/m/Y H:i') }}</p>
                            <x-status-badge status="en_route" pulse class="mt-4" />
                        @else
                            <x-empty-state class="mt-5 p-6" title="Aucune position GPS" message="Le marqueur live apparaitra des que le livreur partage sa position." icon="G" />
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>
