<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Supervision des livraisons" subtitle="Contrôlez toutes les livraisons, livreurs, statuts et alertes de retard." badge="Administration" />
    </x-slot>

    <div class="py-8">
        <div class="sd-shell space-y-6">
            <form method="GET" class="sd-filter">
                <div class="grid gap-4 md:grid-cols-5">
                    <x-text-input name="search" class="sd-input block w-full" :value="request('search')" placeholder="Entreprise, client, code" />
                    <select name="statut" class="sd-input block w-full">
                        <option value="">{{ __('Tous statuts') }}</option>
                        @foreach($statuts as $key => $label)
                            <option value="{{ $key }}" @selected(request('statut') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <select name="livreur_id" class="sd-input block w-full">
                        <option value="">{{ __('Tous livreurs') }}</option>
                        @foreach($livreurs as $livreur)
                            <option value="{{ $livreur->id }}" @selected(request('livreur_id') == $livreur->id)>{{ $livreur->user->name }}</option>
                        @endforeach
                    </select>
                    <x-text-input name="date_livraison" type="date" class="sd-input block w-full" :value="request('date_livraison')" />
                    <div class="flex gap-2">
                        <button class="sd-btn-primary">{{ __('Filtrer') }}</button>
                        <a href="{{ route('admin.livraisons.index') }}" class="sd-btn-secondary">{{ __('Reset') }}</a>
                    </div>
                </div>
            </form>

            <div class="sd-table-wrap">
                <div class="overflow-x-auto">
                    <table class="sd-table">
                        <thead>
                            <tr>
                                @foreach(['Ref','Entreprise','Livreur','Date','Colis','Statut','Risque','Actions'] as $h)
                                    <th>{{ __($h) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($livraisons as $livraison)
                                <tr>
                                    <td class="font-black text-slate-950">#{{ $livraison->id }}</td>
                                    <td>
                                        <p class="font-semibold text-slate-900">{{ $livraison->entreprise?->nom_entreprise }}</p>
                                        <p class="text-xs text-slate-500">{{ $livraison->pointCollecte?->ville ?? '-' }}</p>
                                    </td>
                                    <td>{{ $livraison->livreur?->user?->name ?? 'Non assigné' }}</td>
                                    <td>{{ $livraison->date_livraison?->format('d/m/Y') ?? '-' }}</td>
                                    <td>{{ $livraison->colis_count }}</td>
                                    <td><x-status-badge :status="$livraison->statut" :pulse="$livraison->statut === 'en_route'" /></td>
                                    <td>
                                        <span class="rounded-full {{ $livraison->retard_predit ? 'bg-rose-50 text-rose-700 ring-rose-200' : 'bg-emerald-50 text-emerald-700 ring-emerald-200' }} px-2.5 py-1 text-xs font-bold ring-1">
                                            {{ $livraison->retard_predit ? 'Retard prédit' : 'Normal' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a class="font-bold text-indigo-700 hover:text-indigo-900" href="{{ route('admin.livraisons.show', $livraison) }}">{{ __('Voir') }}</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-12">
                                        <x-empty-state title="Aucune livraison trouvée" message="Essayez de modifier les filtres de supervision." icon="T" />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-100 px-4 py-3">{{ $livraisons->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
