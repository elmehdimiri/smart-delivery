<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Cockpit livreur" subtitle="Tournees, GPS live et progression en temps reel" badge="Terrain">
            <x-slot name="actions">
                <a href="{{ route('livreur.livraisons.index') }}" class="sd-btn-primary">{{ __('Mes tournees') }}</a>
                <a href="{{ route('livreur.livraisons.index', ['statut' => 'en_route']) }}" class="sd-btn-secondary">{{ __('Suivi GPS') }}</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="sd-shell space-y-8">
            <x-role-hero
                role="livreur"
                title="Cockpit livreur"
                subtitle="Vos tournées, transitions strictes, GPS live et missions du jour dans un espace terrain clair."
                badge="Terrain connecté"
            >
                <x-slot name="actions">
                    <a href="{{ route('livreur.livraisons.index') }}" class="rounded-xl bg-white px-4 py-2.5 text-sm font-black text-slate-950 transition hover:bg-amber-50">Mes tournées</a>
                    <a href="{{ route('livreur.livraisons.index', ['statut' => 'en_route']) }}" class="rounded-xl border border-white/20 px-4 py-2.5 text-sm font-black text-white transition hover:bg-white/10">Suivi GPS</a>
                </x-slot>
            </x-role-hero>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <x-kpi-card label="Livraisons assignees" :value="$stats['total']" tone="indigo" icon="T" />
                <x-kpi-card label="En collecte" :value="$stats['en_collecte']" tone="amber" icon="C" />
                <x-kpi-card label="En route" :value="$stats['en_route']" tone="purple" icon="G" hint="GPS actif" />
                <x-kpi-card label="Livrees" :value="$stats['livree']" tone="emerald" icon="✓" />
                <x-kpi-card label="Aujourd'hui" :value="$stats['aujourdhui']" tone="sky" icon="J" />
                <div class="sd-card sd-card-hover p-5">
                    <p class="text-sm font-medium text-slate-500">{{ __('Derniere position GPS') }}</p>
                    @if ($stats['derniere_position'])
                        <p class="mt-3 text-sm font-bold text-slate-950">{{ $stats['derniere_position']->latitude }}, {{ $stats['derniere_position']->longitude }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $stats['derniere_position']->recorded_at?->format('d/m/Y H:i') }}</p>
                        <x-status-badge status="en_route" pulse class="mt-4" />
                    @else
                        <p class="mt-3 text-sm font-semibold text-slate-500">{{ __('Aucune position') }}</p>
                    @endif
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="sd-panel p-6 lg:col-span-2">
                    <h3 class="text-lg font-bold text-slate-950">{{ __('Actions rapides') }}</h3>
                    <div class="mt-5 grid gap-3 sm:grid-cols-4">
                        <x-action-card :href="route('livreur.livraisons.index')" title="Mes tournées" description="Toutes les missions assignées." tone="sky" icon="T" />
                        <x-action-card :href="route('livreur.livraisons.index', ['statut' => 'en_route'])" title="En cours" description="Livraisons avec GPS live." tone="amber" icon="G" />
                        <x-action-card :href="route('livreur.livraisons.index', ['statut' => 'en_collecte'])" title="Collecte" description="Prochaines transitions." tone="indigo" icon="C" />
                        <x-action-card :href="route('livreur.livraisons.index', ['statut' => 'livree'])" title="Historique" description="Missions terminées." tone="emerald" icon="OK" />
                    </div>
                </div>

                <div class="sd-panel p-6">
                    <h3 class="text-lg font-bold text-slate-950">{{ __('Etat terrain') }}</h3>
                    <div class="mt-5 space-y-3">
                        <x-activity-item title="GPS pret" meta="Utilisez la position actuelle dans chaque livraison" tone="emerald" />
                        <x-activity-item title="Workflow strict" meta="Collecte, en route, puis livraison terminee" tone="indigo" />
                        <x-activity-item title="Clients informes" meta="Notifications automatiques a chaque etape critique" tone="purple" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
