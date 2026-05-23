<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Mes livraisons assignées" subtitle="Consultez vos tournées, ETA, GPS et transitions de statut." badge="Livreur terrain" />
    </x-slot>

    @php
        $badge = fn ($statut) => [
            'en_attente' => 'bg-gray-100 text-gray-700 ring-gray-600/20',
            'assignee' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
            'en_collecte' => 'bg-yellow-50 text-yellow-800 ring-yellow-600/20',
            'en_route' => 'bg-purple-50 text-purple-700 ring-purple-600/20',
            'livree' => 'bg-green-50 text-green-700 ring-green-600/20',
            'annulee' => 'bg-red-50 text-red-700 ring-red-600/20',
        ][$statut] ?? 'bg-gray-100 text-gray-700 ring-gray-600/20';
    @endphp

    <div class="py-10">
        <div class="sd-shell space-y-6">
            <form method="GET" class="sd-filter">
                <div class="grid gap-4 md:grid-cols-4">
                    <div>
                        <x-input-label for="search" :value="__('Recherche')" />
                        <x-text-input id="search" name="search" class="sd-input mt-1 block w-full" :value="request('search')" placeholder="Entreprise, client, code" />
                    </div>
                    <div>
                        <x-input-label for="statut" :value="__('Statut')" />
                        <select id="statut" name="statut" class="sd-input mt-1 block w-full">
                            <option value="">{{ __('Tous') }}</option>
                            @foreach ($statuts as $key => $label)
                                <option value="{{ $key }}" @selected(request('statut') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="date_livraison" :value="__('Date livraison')" />
                        <x-text-input id="date_livraison" name="date_livraison" type="date" class="sd-input mt-1 block w-full" :value="request('date_livraison')" />
                    </div>
                    <div class="flex items-end gap-2">
                        <button class="sd-btn-primary">{{ __('Filtrer') }}</button>
                        <a href="{{ route('livreur.livraisons.index') }}" class="sd-btn-secondary">{{ __('Reset') }}</a>
                    </div>
                </div>
            </form>

            <div class="grid gap-4">
                @forelse ($livraisons as $livraison)
                    <div class="sd-card sd-card-hover p-5">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-3">
                                    <h3 class="text-lg font-semibold text-gray-900">Livraison #{{ $livraison->id }}</h3>
                                    <x-status-badge :status="$livraison->statut" :pulse="$livraison->statut === 'en_route'" />
                                    @if ($livraison->retard_predit)
                                        <span class="inline-flex rounded-full bg-red-50 px-2 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/20">{{ __('Retard predit') }}</span>
                                    @endif
                                </div>
                                <dl class="mt-4 grid gap-3 text-sm text-gray-600 sm:grid-cols-2 lg:grid-cols-4">
                                    <div><dt class="font-medium text-gray-500">{{ __('Entreprise') }}</dt><dd>{{ $livraison->entreprise->nom_entreprise }}</dd></div>
                                    <div><dt class="font-medium text-gray-500">{{ __('Point collecte') }}</dt><dd>{{ $livraison->pointCollecte?->nom }} - {{ $livraison->pointCollecte?->ville }}</dd></div>
                                    <div><dt class="font-medium text-gray-500">{{ __('Date') }}</dt><dd>{{ $livraison->date_livraison?->format('d/m/Y') ?? '-' }}</dd></div>
                                    <div><dt class="font-medium text-gray-500">{{ __('Colis') }}</dt><dd>{{ $livraison->colis_count }}</dd></div>
                                    <div><dt class="font-medium text-gray-500">{{ __('ETA') }}</dt><dd>{{ $livraison->eta?->format('d/m/Y H:i') ?? '-' }}</dd></div>
                                    <div><dt class="font-medium text-gray-500">{{ __('Distance route') }}</dt><dd>{{ $livraison->route?->distance_totale ? $livraison->route->distance_totale.' km' : '-' }}</dd></div>
                                </dl>
                            </div>
                            <a href="{{ route('livreur.livraisons.show', $livraison) }}" class="sd-btn-primary">
                                {{ __('Voir details') }}
                            </a>
                        </div>
                    </div>
                @empty
                    <x-empty-state title="Aucune livraison assignee" message="Vos tournees apparaitront ici des leur affectation." icon="G" />
                @endforelse
            </div>

            {{ $livraisons->links() }}
        </div>
    </div>
</x-app-layout>
