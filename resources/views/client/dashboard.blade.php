<x-app-layout>
    <x-slot name="header">
        <x-page-header
            title="Espace client"
            subtitle="Suivez vos colis, ETA, alertes et positions livreur en temps réel."
            badge="Expérience livraison premium"
        >
            <x-slot name="actions">
                <a href="{{ route('tracking.form') }}" class="rounded-xl bg-slate-950 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-indigo-700">Suivre un colis</a>
                <a href="{{ route('client.livraisons.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-50">Mes livraisons</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="sd-shell space-y-8 py-8">
        <x-role-hero
            role="client"
            title="Espace client"
            subtitle="Retrouvez vos colis, alertes, ETA et suivi GPS dans une expérience client fluide."
            badge="Tracking intelligent"
        >
            <x-slot name="actions">
                <a href="{{ route('tracking.form') }}" class="rounded-xl bg-white px-4 py-2.5 text-sm font-black text-slate-950 transition hover:bg-orange-50">Suivre un colis</a>
                <a href="{{ route('client.livraisons.index') }}" class="rounded-xl border border-white/20 px-4 py-2.5 text-sm font-black text-white transition hover:bg-white/10">Mes colis</a>
            </x-slot>
        </x-role-hero>

        <section class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            <x-kpi-card label="Total colis" :value="$stats['total_colis']" hint="Tous vos colis enregistrés" tone="indigo" icon="C" />
            <x-kpi-card label="Livraisons en cours" :value="$stats['en_cours']" hint="ETA et GPS suivis en live" tone="purple" icon="L" />
            <x-kpi-card label="Livraisons livrées" :value="$stats['livres']" hint="Historique disponible" tone="emerald" icon="OK" />
            <x-kpi-card label="Notifications non lues" :value="$stats['notifications_non_lues']" hint="Alertes ETA, retard, livraison" tone="amber" icon="!" />
        </section>

        <section class="grid gap-6 xl:grid-cols-[1.6fr_1fr]">
            <div class="sd-panel overflow-hidden">
                <div class="flex flex-col gap-3 border-b border-slate-100 p-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-slate-950">Colis récents</h3>
                        <p class="mt-1 text-sm text-slate-500">Vue rapide de vos livraisons actives et de leurs ETA.</p>
                    </div>
                    <a href="{{ route('client.livraisons.index') }}" class="text-sm font-bold text-indigo-700 hover:text-indigo-900">Voir tout</a>
                </div>

                @if ($recentColis->isEmpty())
                    <div class="p-6">
                        <x-empty-state title="Aucune livraison disponible" message="Vos colis suivis apparaîtront ici dès qu’une entreprise crée une livraison." icon="C" />
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($recentColis as $colis)
                            @php($livraison = $colis->livraison)
                            <a href="{{ route('client.livraisons.show', $livraison) }}" class="block p-5 transition hover:bg-indigo-50/40">
                                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="font-black text-slate-950">{{ $colis->code_suivi }}</p>
                                            <x-status-badge :status="$colis->statut" :pulse="$livraison?->statut === 'en_route'" />
                                        </div>
                                        <p class="mt-2 text-sm text-slate-500">{{ $livraison?->entreprise?->nom_entreprise ?? 'Entreprise' }} · {{ $livraison?->pointCollecte?->ville ?? $client->ville ?? 'Ville non définie' }}</p>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3 text-sm sm:grid-cols-3">
                                        <div class="rounded-2xl bg-white px-4 py-3 ring-1 ring-slate-200">
                                            <p class="text-xs font-semibold text-slate-500">ETA</p>
                                            <p class="mt-1 font-black text-slate-950">{{ $livraison?->eta?->format('H:i') ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-2xl bg-white px-4 py-3 ring-1 ring-slate-200">
                                            <p class="text-xs font-semibold text-slate-500">Retard</p>
                                            <p class="mt-1 font-black {{ $livraison?->retard_predit ? 'text-rose-700' : 'text-emerald-700' }}">{{ $livraison?->delay_risk_level ?? 'faible' }}</p>
                                        </div>
                                        <div class="hidden rounded-2xl bg-white px-4 py-3 ring-1 ring-slate-200 sm:block">
                                            <p class="text-xs font-semibold text-slate-500">Livreur</p>
                                            <p class="mt-1 font-black text-slate-950">{{ $livraison?->livreur?->user?->name ?? 'À assigner' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                <div class="sd-panel p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-slate-950">Notifications</h3>
                            <p class="mt-1 text-sm text-slate-500">Alertes clients récentes.</p>
                        </div>
                        <a href="{{ route('client.notifications.index') }}" class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-black text-indigo-700 ring-1 ring-indigo-100">Centre</a>
                    </div>
                    <div class="mt-5 space-y-2">
                        @forelse ($notifications as $notification)
                            <x-activity-item :title="$notification->message" :meta="$notification->date_envoi?->diffForHumans()" :tone="$notification->lu ? 'indigo' : 'amber'" />
                        @empty
                            <x-empty-state class="p-6" title="Aucune notification" message="Les alertes de livraison apparaîtront ici." icon="N" />
                        @endforelse
                    </div>
                </div>

                <div class="rounded-3xl bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900 p-6 text-white shadow-xl shadow-indigo-200">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-indigo-100 ring-1 ring-white/15">
                        <span class="sd-live-dot"></span>
                        Suivi intelligent
                    </span>
                    <h3 class="mt-5 text-2xl font-black">ETA, GPS et retards prédits dans une seule interface.</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-200">Ouvrez une livraison pour voir la timeline, la position live du livreur et le risque de retard.</p>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
