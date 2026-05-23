<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Statistiques" subtitle="KPI de performance, retards, ETA et volumes opérationnels." badge="Analytics" />
    </x-slot>

    <div class="py-8">
        <div class="sd-shell space-y-8">
            <div class="grid gap-4 md:grid-cols-3 xl:grid-cols-6">
                <x-kpi-card label="Livrées" :value="$deliveredPercent" hint="Pourcentage livré" tone="emerald" icon="%" />
                <x-kpi-card label="En cours" :value="$pendingPercent" hint="Demandes actives" tone="indigo" icon="%" />
                <x-kpi-card label="Retards prédits" :value="$retardsPredits" hint="Alertes IA" tone="rose" icon="!" />
                <x-kpi-card label="Précision ETA" :value="$etaAccuracy" hint="Estimation moyenne" tone="sky" icon="ETA" />
                <x-kpi-card label="Completion" :value="$completionRate" hint="Taux global" tone="purple" icon="OK" />
                <div class="sd-card p-5">
                    <p class="text-sm font-medium text-slate-500">{{ __('Moyennes') }}</p>
                    <p class="mt-3 text-lg font-black text-slate-950">{{ $averageTime }} min</p>
                    <p class="mt-1 text-sm font-bold text-slate-500">{{ $averageDistance }} km</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="sd-panel p-6">
                    <h3 class="text-lg font-black text-slate-950">{{ __('Livraisons par statut') }}</h3>
                    <div class="mt-5 space-y-4">
                        @foreach($byStatus as $status => $total)
                            <div>
                                <div class="flex items-center justify-between">
                                    <x-status-badge :status="$status" :pulse="$status === 'en_route'" />
                                    <span class="font-black text-slate-950">{{ $total }}</span>
                                </div>
                                <x-progress-stat label="" :value="min(100, $total * 10)" tone="indigo" class="mt-2" />
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="sd-panel p-6">
                    <h3 class="text-lg font-black text-slate-950">{{ __('7 derniers jours') }}</h3>
                    <div class="mt-6 flex h-48 items-end gap-3">
                        @foreach($lastSevenDays as $day)
                            <div class="flex flex-1 flex-col items-center justify-end gap-2">
                                <div class="w-full rounded-t-2xl bg-gradient-to-t from-indigo-600 to-sky-400 shadow-sm" style="height: {{ max(10, $day['total'] * 18) }}px"></div>
                                <span class="text-xs font-bold text-slate-500">{{ $day['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="sd-panel p-6">
                    <h3 class="text-lg font-black text-slate-950">{{ __('Top livreurs') }}</h3>
                    <div class="mt-5 space-y-3">
                        @forelse($topLivreurs as $livreur)
                            <x-activity-item :title="$livreur->user->name" :meta="$livreur->livrees_count.' livraisons livrées'" tone="emerald" />
                        @empty
                            <x-empty-state class="p-6" title="Aucun livreur" message="Les performances apparaîtront ici." icon="L" />
                        @endforelse
                    </div>
                </div>
                <div class="sd-panel p-6">
                    <h3 class="text-lg font-black text-slate-950">{{ __('Top entreprises') }}</h3>
                    <div class="mt-5 space-y-3">
                        @forelse($topEntreprises as $entreprise)
                            <x-activity-item :title="$entreprise->nom_entreprise" :meta="$entreprise->livraisons_count.' livraisons'" tone="indigo" />
                        @empty
                            <x-empty-state class="p-6" title="Aucune entreprise" message="Les volumes apparaîtront ici." icon="E" />
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
