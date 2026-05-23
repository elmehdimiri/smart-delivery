<x-app-layout>
    <x-slot name="header">
        <span class="sr-only">{{ __('Tableau de bord entreprise') }}</span>
        <x-page-header title="Espace entreprise" subtitle="Pilotez vos demandes, colis et retards predits" badge="Logistique client">
            <x-slot name="actions">
                <a href="{{ route('entreprise.livraisons.create') }}" class="sd-btn-primary">{{ __('Nouvelle livraison') }}</a>
                <a href="{{ route('entreprise.livraisons.index') }}" class="sd-btn-secondary">{{ __('Mes livraisons') }}</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="sd-shell space-y-8">
            <x-role-hero
                role="entreprise"
                title="Espace entreprise"
                subtitle="Créez des demandes, suivez les colis, affectez les livreurs et surveillez les ETA en temps réel."
                badge="Opérations actives"
            >
                <x-slot name="actions">
                    <a href="{{ route('entreprise.livraisons.create') }}" class="rounded-xl bg-white px-4 py-2.5 text-sm font-black text-slate-950 transition hover:bg-emerald-50">Nouvelle livraison</a>
                    <a href="{{ route('entreprise.livraisons.index') }}" class="rounded-xl border border-white/20 px-4 py-2.5 text-sm font-black text-white transition hover:bg-white/10">Mes livraisons</a>
                </x-slot>
            </x-role-hero>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <x-kpi-card label="Total livraisons" :value="$stats['total_livraisons']" tone="indigo" icon="T" />
                <x-kpi-card label="En attente" :value="$stats['en_attente']" tone="amber" icon="A" />
                <x-kpi-card label="En route" :value="$stats['en_route']" tone="purple" icon="R" :hint="'Actualisation GPS active'" />
                <x-kpi-card label="Livrees" :value="$stats['livree']" tone="emerald" icon="✓" />
                <x-kpi-card label="Assignees" :value="$stats['assignee']" tone="sky" icon="L" />
                <x-kpi-card label="Total colis" :value="$stats['total_colis']" tone="slate" icon="C" />
                <x-kpi-card label="Retards predits" :value="$stats['retards_predits']" tone="rose" icon="!" />
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="sd-panel p-6 lg:col-span-2">
                    <h3 class="text-lg font-bold text-slate-950">{{ __('Parcours operationnel') }}</h3>
                    <div class="mt-5 grid gap-3 sm:grid-cols-4">
                        <x-action-card :href="route('entreprise.livraisons.create')" title="Nouvelle livraison" description="Créer une demande complète." tone="emerald" icon="+" />
                        <x-action-card :href="route('entreprise.livraisons.index')" title="Mes livraisons" description="Filtrer et superviser." tone="indigo" icon="T" />
                        <x-action-card :href="route('entreprise.livraisons.index', ['statut' => 'livree'])" title="Historique" description="Livraisons terminées." tone="sky" icon="H" />
                        <x-action-card :href="route('entreprise.livraisons.create').'#point_collecte_id'" title="Points collecte" description="Choisir le hub adapté." tone="amber" icon="P" />
                    </div>
                </div>

                <div class="sd-panel p-6">
                    <h3 class="text-lg font-bold text-slate-950">{{ __('Sante livraison') }}</h3>
                    <div class="mt-5 space-y-4">
                        <div>
                            <x-progress-stat label="Taux livré" :value="$stats['total_livraisons'] ? round($stats['livree'] / $stats['total_livraisons'] * 100) : 0" tone="emerald" />
                        </div>
                        <x-activity-item title="Surveillance IA active" meta="Prediction des retards et ETA visibles dans les details" tone="purple" />
                        <x-activity-item title="Suivi colis public" meta="Chaque code de suivi donne acces au tracking live" tone="emerald" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
