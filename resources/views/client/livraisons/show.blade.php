<x-app-layout>
    <x-slot name="header">
        <x-page-header
            title="Suivi livraison"
            :subtitle="'Code principal: '.($primaryColis?->code_suivi ?? 'Colis client')"
            badge="Tracking privé"
        >
            <x-slot name="actions">
                <a href="{{ route('client.livraisons.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">Retour</a>
                @if ($primaryColis)
                    <a href="{{ route('tracking.show', $primaryColis->code_suivi) }}" class="rounded-xl bg-slate-950 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700">Tracking public</a>
                @endif
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="sd-shell space-y-6 py-8">
        <section class="overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900 text-white shadow-xl shadow-indigo-200">
            <div class="grid gap-6 p-6 lg:grid-cols-[1.25fr_0.75fr] lg:p-8">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <x-status-badge :status="$livraison->statut" :pulse="$livraison->statut === 'en_route'" />
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-white ring-1 ring-white/15">
                            <span class="sd-live-dot"></span>
                            Suivi live
                        </span>
                    </div>
                    <h3 class="mt-5 text-3xl font-black tracking-tight">Votre livraison est suivie en temps réel.</h3>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-200">ETA, position du livreur, prédiction de retard et progression sont centralisés pour une expérience claire.</p>
                </div>
                <div class="grid gap-3 sm:grid-cols-3 lg:grid-cols-1">
                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                        <p class="text-xs font-bold uppercase text-indigo-100">Arrivée estimée</p>
                        <p class="mt-1 text-xl font-black">{{ $livraison->eta?->format('d/m/Y H:i') ?? '-' }}</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                        <p class="text-xs font-bold uppercase text-indigo-100">Temps restant</p>
                        <p class="mt-1 text-xl font-black">{{ $livraison->temps_restant ? $livraison->temps_restant.' min' : '-' }}</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                        <p class="text-xs font-bold uppercase text-indigo-100">Risque retard</p>
                        <p class="mt-1 text-xl font-black">{{ $livraison->delay_risk_level ?? 'faible' }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="sd-panel p-6">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-950">Progression de livraison</h3>
                    <p class="mt-1 text-sm text-slate-500">Timeline professionnelle du parcours colis.</p>
                </div>
                <x-status-badge :status="$primaryColis?->statut ?? $livraison->statut" :pulse="$livraison->statut === 'en_route'" />
            </div>
            <div class="mt-6">
                @include('client.partials.timeline', ['status' => $livraison->statut])
            </div>
        </section>

        @if ($primaryColis)
            <x-delivery-map :livraison="$livraison" :latest-position="$latestPosition" :poll-url="route('tracking.latest', $primaryColis->code_suivi)" title="Carte live privée" />
        @endif

        <section class="grid gap-6 lg:grid-cols-3">
            <div class="sd-panel p-6 lg:col-span-2">
                <h3 class="text-lg font-bold text-slate-950">Colis associés</h3>
                <div class="mt-5 grid gap-3">
                    @foreach ($livraison->colis as $colis)
                        <div class="rounded-2xl border border-slate-200 bg-white p-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="font-black text-slate-950">{{ $colis->code_suivi }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $colis->type ?? 'Colis standard' }} · {{ $colis->poids ?? '-' }} kg</p>
                                </div>
                                <x-status-badge :status="$colis->statut" />
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-6">
                <div class="sd-panel p-6">
                    <h3 class="text-lg font-bold text-slate-950">Livreur</h3>
                    <p class="mt-4 font-black text-slate-950">{{ $livraison->livreur?->user?->name ?? 'Non assigné' }}</p>
                    <p class="mt-1 text-sm text-slate-500">{{ $livraison->livreur?->vehicule ?? 'Véhicule à confirmer' }}</p>
                </div>
                <div class="sd-panel p-6">
                    <h3 class="text-lg font-bold text-slate-950">Dernière position GPS</h3>
                    @if ($latestPosition)
                        <p class="mt-4 text-sm font-bold text-slate-950">{{ $latestPosition->latitude }}, {{ $latestPosition->longitude }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $latestPosition->recorded_at?->format('d/m/Y H:i') }}</p>
                    @else
                        <p class="mt-4 text-sm text-slate-500">Aucune position GPS disponible pour le moment.</p>
                    @endif
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
