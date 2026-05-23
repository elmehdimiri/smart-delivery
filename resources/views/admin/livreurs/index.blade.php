<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Livreurs" subtitle="Statuts terrain, véhicules, GPS et livraisons assignées." badge="Administration" />
    </x-slot>

    <div class="py-8">
        <div class="sd-shell space-y-6">
            <form method="GET" class="sd-filter">
                <div class="grid gap-3 md:grid-cols-3">
                    <x-text-input name="search" class="sd-input block w-full" :value="request('search')" placeholder="Nom, email, véhicule" />
                    <select name="statut" class="sd-input block w-full">
                        @foreach([''=>'Tous'] + $statuts as $key => $label)
                            <option value="{{ $key }}" @selected(request('statut') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="sd-btn-primary">{{ __('Filtrer') }}</button>
                </div>
            </form>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse($livreurs as $livreur)
                    <div class="sd-card sd-card-hover p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="font-black text-slate-950">{{ $livreur->user->name }}</h3>
                                <p class="mt-1 text-sm text-slate-500">{{ $livreur->user->email }}</p>
                            </div>
                            <x-status-badge :status="$livreur->statut" />
                        </div>
                        <dl class="mt-5 grid gap-3 text-sm">
                            <div class="rounded-2xl bg-slate-50 p-3"><dt class="font-bold text-slate-500">Véhicule</dt><dd class="mt-1 text-slate-950">{{ $livreur->vehicule ?? '-' }}</dd></div>
                            <div class="rounded-2xl bg-slate-50 p-3"><dt class="font-bold text-slate-500">Livraisons</dt><dd class="mt-1 text-slate-950">{{ $livreur->livraisons_count }}</dd></div>
                        </dl>
                        <div class="mt-5 flex gap-3">
                            <a class="sd-btn-primary flex-1" href="{{ route('admin.livreurs.show',$livreur) }}">{{ __('Voir') }}</a>
                            <a class="sd-btn-secondary flex-1" href="{{ route('admin.livreurs.edit',$livreur) }}">{{ __('Modifier') }}</a>
                        </div>
                    </div>
                @empty
                    <x-empty-state class="md:col-span-2 xl:col-span-3" title="Aucun livreur trouvé" message="Ajustez les filtres terrain." icon="L" />
                @endforelse
            </div>
            {{ $livreurs->links() }}
        </div>
    </div>
</x-app-layout>
