<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Entreprises" subtitle="Supervisez les comptes professionnels, volumes et responsables." badge="Administration" />
    </x-slot>

    <div class="py-8">
        <div class="sd-shell space-y-6">
            <form method="GET" class="sd-filter">
                <div class="flex flex-col gap-3 sm:flex-row">
                    <x-text-input name="search" class="sd-input block w-full" :value="request('search')" placeholder="Entreprise, responsable, email, ville" />
                    <button class="sd-btn-primary">{{ __('Filtrer') }}</button>
                </div>
            </form>

            <div class="sd-table-wrap">
                <div class="overflow-x-auto">
                    <table class="sd-table">
                        <thead><tr>@foreach(['Entreprise','Responsable','Ville','Livraisons','Actions'] as $h)<th>{{ __($h) }}</th>@endforeach</tr></thead>
                        <tbody>
                            @forelse($entreprises as $entreprise)
                                <tr>
                                    <td class="font-black text-slate-950">{{ $entreprise->nom_entreprise }}</td>
                                    <td>
                                        <p class="font-semibold text-slate-900">{{ $entreprise->user->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $entreprise->user->email }}</p>
                                    </td>
                                    <td>{{ $entreprise->ville }}</td>
                                    <td><span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-black text-indigo-700 ring-1 ring-indigo-100">{{ $entreprise->livraisons_count }} livraisons</span></td>
                                    <td>
                                        <div class="flex gap-3">
                                            <a class="font-bold text-indigo-700" href="{{ route('admin.entreprises.show',$entreprise) }}">{{ __('Voir') }}</a>
                                            <a class="font-bold text-slate-700" href="{{ route('admin.entreprises.edit',$entreprise) }}">{{ __('Modifier') }}</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-12"><x-empty-state title="Aucune entreprise trouvée" message="Ajustez votre recherche." icon="E" /></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-100 px-4 py-3">{{ $entreprises->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
