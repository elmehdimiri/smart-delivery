<x-app-layout>
    <x-slot name="header">
        <span class="sr-only">{{ __('Tableau de bord administrateur') }}</span>
        <x-page-header
            title="Centre de supervision"
            subtitle="Vue d'ensemble operationnelle de Smart Delivery"
            badge="Administration"
        >
            <x-slot name="actions">
                <a href="{{ route('admin.livraisons.index') }}" class="sd-btn-primary">{{ __('Superviser') }}</a>
                <a href="{{ route('admin.statistiques.index') }}" class="sd-btn-secondary">{{ __('Statistiques') }}</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="sd-shell space-y-8">
            <x-role-hero
                role="admin"
                title="Centre de supervision"
                subtitle="Pilotez utilisateurs, entreprises, livreurs, livraisons et signaux de retard depuis un cockpit unique."
                badge="Supervision live"
            >
                <x-slot name="actions">
                    <a href="{{ route('admin.livraisons.index') }}" class="rounded-xl bg-white px-4 py-2.5 text-sm font-black text-slate-950 transition hover:bg-indigo-50">Superviser les livraisons</a>
                    <a href="{{ route('admin.statistiques.index') }}" class="rounded-xl border border-white/20 px-4 py-2.5 text-sm font-black text-white transition hover:bg-white/10">Voir les statistiques</a>
                </x-slot>
            </x-role-hero>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <x-kpi-card label="Utilisateurs" :value="$stats['users']" tone="indigo" icon="U" hint="Tous roles confondus" />
                <x-kpi-card label="Entreprises" :value="$stats['entreprises']" tone="sky" icon="E" hint="Comptes professionnels" />
                <x-kpi-card label="Livreurs" :value="$stats['livreurs']" tone="emerald" icon="L" hint="Equipe terrain" />
                <x-kpi-card label="Livraisons" :value="$stats['livraisons']" tone="purple" icon="T" hint="Volume global" />
                <x-kpi-card label="Retards predits" :value="$stats['retards_predits']" tone="rose" icon="!" hint="Surveillance IA" />
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="sd-panel p-6 lg:col-span-2">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-slate-950">{{ __('Flux de livraisons') }}</h3>
                            <p class="text-sm text-slate-500">{{ __('Dernieres operations detectees') }}</p>
                        </div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700"><span class="sd-live-dot"></span>{{ __('Live') }}</span>
                    </div>

                    <div class="mt-5 space-y-1">
                        @forelse ($recentLivraisons as $livraison)
                            <x-activity-item
                                :title="'Livraison #'.$livraison->id.' - '.$livraison->entreprise?->nom_entreprise"
                                :meta="($livraison->pointCollecte?->ville ?? 'Ville non definie').' | '.$livraison->statut"
                                :tone="$livraison->statut === 'livree' ? 'emerald' : ($livraison->retard_predit ? 'rose' : 'indigo')"
                            />
                        @empty
                            <x-empty-state title="Aucune activite" message="Les nouvelles livraisons apparaitront ici." icon="+" />
                        @endforelse
                    </div>
                </div>

                <div class="sd-panel p-6">
                    <h3 class="text-lg font-bold text-slate-950">{{ __('Distribution') }}</h3>
                    <p class="text-sm text-slate-500">{{ __('Etat actuel des livraisons') }}</p>
                    <div class="mt-5 space-y-4">
                        @foreach ($statusDistribution as $status => $total)
                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <x-status-badge :status="$status" :pulse="$status === 'en_route'" />
                                    <span class="font-semibold text-slate-700">{{ $total }}</span>
                                </div>
                                <x-progress-stat label="" :value="min(100, ($total / max($stats['livraisons'], 1)) * 100)" tone="indigo" />
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="sd-panel p-6">
                    <h3 class="text-lg font-bold text-slate-950">{{ __('Actions rapides') }}</h3>
                    <div class="mt-5 grid gap-3">
                        <x-action-card :href="route('admin.users.index')" title="Gérer les utilisateurs" description="Comptes, rôles et profils liés." tone="indigo" icon="U" />
                        <x-action-card :href="route('admin.entreprises.index')" title="Gérer les entreprises" description="Suivre les volumes par société." tone="sky" icon="E" />
                        <x-action-card :href="route('admin.livreurs.index')" title="Gérer les livreurs" description="Statuts, véhicules et GPS." tone="emerald" icon="L" />
                    </div>
                </div>

                <div class="sd-panel p-6 lg:col-span-2">
                    <h3 class="text-lg font-bold text-slate-950">{{ __('Derniers utilisateurs') }}</h3>
                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        @foreach ($latestUsers as $user)
                            <a href="{{ route('admin.users.show', $user) }}" class="rounded-xl border border-slate-100 p-4 transition hover:border-indigo-200 hover:bg-indigo-50/50">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $user->name }}</p>
                                        <p class="text-sm text-slate-500">{{ $user->email }}</p>
                                    </div>
                                    <x-status-badge :status="$user->role" />
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
