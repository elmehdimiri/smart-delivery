<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Mes livraisons" subtitle="Suivez vos demandes, colis, ETA et risques de retard." badge="Entreprise">
            <x-slot name="actions">
                <a href="{{ route('entreprise.livraisons.create') }}" class="sd-btn-primary">{{ __('Nouvelle livraison') }}</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-10">
        <div class="sd-shell space-y-6">
            @if (session('success'))
                <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <form method="GET" class="sd-filter">
                <div class="grid gap-4 md:grid-cols-4">
                    <div>
                        <x-input-label for="search" :value="__('Recherche')" />
                        <x-text-input id="search" name="search" class="sd-input mt-1 block w-full" :value="request('search')" placeholder="Code suivi ou client" />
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
                        <a href="{{ route('entreprise.livraisons.index') }}" class="sd-btn-secondary">
                            {{ __('Reset') }}
                        </a>
                    </div>
                </div>
            </form>

            <div class="sd-table-wrap">
                <div class="overflow-x-auto">
                    <table class="sd-table">
                        <thead>
                            <tr>
                                @foreach (['Reference', 'Date', 'Point collecte', 'Livreur', 'Colis', 'Statut', 'Distance', 'Temps', 'Retard', 'Actions'] as $heading)
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __($heading) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($livraisons as $livraison)
                                @php
                                    $badgeClasses = [
                                        'en_attente' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                        'assignee' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                        'en_collecte' => 'bg-purple-50 text-purple-700 ring-purple-600/20',
                                        'en_route' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
                                        'livree' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                        'annulee' => 'bg-red-50 text-red-700 ring-red-600/20',
                                    ][$livraison->statut] ?? 'bg-gray-50 text-gray-700 ring-gray-600/20';
                                @endphp
                                <tr>
                                    <td class="px-4 py-4 text-sm font-semibold text-gray-900">#{{ $livraison->id }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $livraison->date_livraison?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $livraison->pointCollecte?->nom ?? '-' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $livraison->livreur?->user?->name ?? 'Non assigne' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $livraison->colis_count }}</td>
                                    <td class="px-4 py-4 text-sm">
                                        <x-status-badge :status="$livraison->statut" :pulse="$livraison->statut === 'en_route'" />
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $livraison->distance ? $livraison->distance.' km' : '-' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $livraison->temps_estime ? $livraison->temps_estime.' min' : '-' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $livraison->retard_predit ? 'Oui' : 'Non' }}</td>
                                    <td class="px-4 py-4 text-sm">
                                        <div class="flex flex-wrap gap-2">
                                            <a class="font-medium text-indigo-600 hover:text-indigo-900" href="{{ route('entreprise.livraisons.show', $livraison) }}">{{ __('Voir') }}</a>
                                            <a class="font-medium text-gray-700 hover:text-gray-950" href="{{ route('entreprise.livraisons.edit', $livraison) }}">{{ __('Modifier') }}</a>
                                            <form method="POST" action="{{ route('entreprise.livraisons.destroy', $livraison) }}" onsubmit="return confirm('Supprimer cette livraison ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="font-medium text-red-600 hover:text-red-900" type="submit">{{ __('Supprimer') }}</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-12">
                                        <x-empty-state title="Aucune livraison trouvee" message="Les demandes correspondant aux filtres apparaitront ici." icon="T" />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-100 px-4 py-3">
                    {{ $livraisons->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
