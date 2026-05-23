<x-app-layout>
    <x-slot name="header">
        <x-page-header
            title="Mes livraisons"
            subtitle="Recherchez vos codes de suivi, contrôlez les ETA et consultez les positions GPS."
            badge="Suivi client"
        />
    </x-slot>

    <div class="sd-shell space-y-6 py-8">
        <form method="GET" class="sd-panel p-5">
            <div class="grid gap-3 md:grid-cols-[1fr_220px_auto]">
                <div>
                    <label for="search" class="text-sm font-bold text-slate-700">Code de suivi</label>
                    <x-text-input id="search" name="search" class="sd-input mt-2 block w-full" :value="request('search')" placeholder="Ex: SD-2026-0001" />
                </div>
                <div>
                    <label for="status" class="text-sm font-bold text-slate-700">Statut</label>
                    <select id="status" name="status" class="sd-input mt-2 block w-full">
                        <option value="">Tous les statuts</option>
                        @foreach ($statusOptions as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button class="rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white transition hover:-translate-y-0.5 hover:bg-indigo-700">Filtrer</button>
                    <a href="{{ route('client.livraisons.index') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-black text-slate-700 transition hover:bg-slate-50">Réinitialiser</a>
                </div>
            </div>
        </form>

        @if ($livraisons->isEmpty())
            <x-empty-state title="Aucune livraison disponible" message="Aucun colis ne correspond à votre recherche pour le moment." icon="C">
                <x-slot name="actions">
                    <a href="{{ route('tracking.form') }}" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-bold text-white hover:bg-indigo-700">Suivre un colis public</a>
                </x-slot>
            </x-empty-state>
        @else
            <div class="grid gap-5">
                @foreach ($livraisons as $livraison)
                    @php
                        $latestPosition = $livraison->deliveryPositions->first();
                        $clientColis = $livraison->colis;
                        $primaryColis = $clientColis->first();
                    @endphp
                    <article class="sd-card sd-card-hover overflow-hidden">
                        <div class="grid gap-0 lg:grid-cols-[1.25fr_0.75fr]">
                            <div class="p-6">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="text-lg font-black text-slate-950">{{ $primaryColis?->code_suivi ?? 'Colis client' }}</h3>
                                            <x-status-badge :status="$livraison->statut" :pulse="$livraison->statut === 'en_route'" />
                                            <span class="rounded-full {{ $livraison->retard_predit ? 'bg-rose-50 text-rose-700 ring-rose-200' : 'bg-emerald-50 text-emerald-700 ring-emerald-200' }} px-2.5 py-1 text-xs font-bold ring-1">Risque {{ $livraison->delay_risk_level ?? 'faible' }}</span>
                                        </div>
                                        <p class="mt-2 text-sm text-slate-500">{{ $livraison->entreprise?->nom_entreprise }} · {{ $livraison->pointCollecte?->nom ?? 'Point collecte' }}</p>
                                    </div>
                                    <a href="{{ route('client.livraisons.show', $livraison) }}" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-black text-white transition hover:-translate-y-0.5 hover:bg-indigo-700">Voir le suivi</a>
                                </div>

                                <div class="mt-6">
                                    @include('client.partials.timeline', ['status' => $livraison->statut])
                                </div>
                            </div>

                            <div class="border-t border-slate-100 bg-slate-50/70 p-6 lg:border-l lg:border-t-0">
                                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                                    <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
                                        <p class="text-xs font-bold uppercase text-slate-500">Arrivée estimée</p>
                                        <p class="mt-1 text-xl font-black text-slate-950">{{ $livraison->eta?->format('d/m/Y H:i') ?? '-' }}</p>
                                    </div>
                                    <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
                                        <p class="text-xs font-bold uppercase text-slate-500">Livreur</p>
                                        <p class="mt-1 font-black text-slate-950">{{ $livraison->livreur?->user?->name ?? 'Non assigné' }}</p>
                                    </div>
                                    <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
                                        <p class="text-xs font-bold uppercase text-slate-500">Dernière position</p>
                                        <p class="mt-1 text-sm font-bold text-slate-950">{{ $latestPosition ? $latestPosition->recorded_at?->diffForHumans() : 'GPS indisponible' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div>{{ $livraisons->links() }}</div>
        @endif
    </div>
</x-app-layout>
