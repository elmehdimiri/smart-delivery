<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="'Livraison #'.$livraison->id" subtitle="Détails, carte, colis et timeline opérationnelle." badge="Entreprise">
            <x-slot name="actions">
                <a href="{{ route('entreprise.livraisons.index') }}" class="sd-btn-secondary">{{ __('Retour') }}</a>
                <a href="{{ route('entreprise.livraisons.edit', $livraison) }}" class="sd-btn-primary">{{ __('Modifier') }}</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-10">
        <div class="sd-shell space-y-6">
            @if (session('success'))
                <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="sd-panel p-6 lg:col-span-2">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Details') }}</h3>
                        <x-status-badge :status="$livraison->statut" :pulse="$livraison->statut === 'en_route'" />
                    </div>
                    <dl class="mt-6 grid gap-5 sm:grid-cols-2">
                        <div><dt class="text-sm text-gray-500">{{ __('Entreprise') }}</dt><dd class="mt-1 font-medium text-gray-900">{{ $livraison->entreprise->nom_entreprise }}</dd></div>
                        <div><dt class="text-sm text-gray-500">{{ __('Date') }}</dt><dd class="mt-1 font-medium text-gray-900">{{ $livraison->date_livraison?->format('d/m/Y') ?? '-' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">{{ __('Point collecte') }}</dt><dd class="mt-1 font-medium text-gray-900">{{ $livraison->pointCollecte?->nom ?? '-' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">{{ __('Livreur') }}</dt><dd class="mt-1 font-medium text-gray-900">{{ $livraison->livreur?->user?->name ?? 'Non assigne' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">{{ __('Distance') }}</dt><dd class="mt-1 font-medium text-gray-900">{{ $livraison->distance ? $livraison->distance.' km' : '-' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">{{ __('Temps estime') }}</dt><dd class="mt-1 font-medium text-gray-900">{{ $livraison->temps_estime ? $livraison->temps_estime.' min' : '-' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">{{ __('Arrivee estimee') }}</dt><dd class="mt-1 font-medium text-gray-900">{{ $livraison->eta?->format('d/m/Y H:i') ?? '-' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">{{ __('Risque retard') }}</dt><dd class="mt-1 font-medium {{ $livraison->retard_predit ? 'text-red-700' : 'text-emerald-700' }}">{{ $livraison->delay_risk_level ?? 'faible' }}</dd></div>
                    </dl>
                </div>

                <div class="sd-panel p-6">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Route') }}</h3>
                    <dl class="mt-6 space-y-4">
                        <div><dt class="text-sm text-gray-500">{{ __('Distance totale') }}</dt><dd class="font-medium text-gray-900">{{ $livraison->route?->distance_totale ? $livraison->route->distance_totale.' km' : '-' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">{{ __('Temps total') }}</dt><dd class="font-medium text-gray-900">{{ $livraison->route?->temps_total ? $livraison->route->temps_total.' min' : '-' }}</dd></div>
                    </dl>
                </div>
            </div>

            <x-delivery-map :livraison="$livraison" :latest-position="$latestPosition" :title="__('Carte intelligente de livraison')" />

            <div class="sd-panel p-6">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('Suivi du statut') }}</h3>
                <div class="mt-5 grid gap-3 sm:grid-cols-5">
                    @foreach ($timeline as $step)
                        <div class="rounded-md border px-3 py-3 text-sm font-semibold {{ $step['active'] ? 'border-indigo-200 bg-indigo-50 text-indigo-700' : 'border-gray-200 text-gray-500' }}">
                            {{ $step['label'] }}
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="sd-table-wrap">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Colis') }}</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="sd-table">
                        <thead>
                            <tr>
                                @foreach (['Code suivi', 'Client', 'Ville', 'Poids', 'Type', 'Statut'] as $heading)
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __($heading) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($livraison->colis as $colis)
                                <tr>
                                    <td class="px-4 py-4 text-sm font-semibold text-gray-900">{{ $colis->code_suivi }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $colis->client->user->name }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $colis->client->ville ?? '-' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $colis->poids ? $colis->poids.' kg' : '-' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $colis->type ?? '-' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600"><x-status-badge :status="$colis->statut" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <form method="POST" action="{{ route('entreprise.livraisons.destroy', $livraison) }}" onsubmit="return confirm('Supprimer cette livraison ?')" class="flex justify-end">
                @csrf
                @method('DELETE')
                <button class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-bold text-white hover:bg-rose-700" type="submit">{{ __('Supprimer') }}</button>
            </form>
        </div>
    </div>
</x-app-layout>
