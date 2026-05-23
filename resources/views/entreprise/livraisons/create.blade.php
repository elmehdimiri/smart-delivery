<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Nouvelle livraison" subtitle="Créez une demande, affectez un livreur et ajoutez les colis client." badge="Entreprise">
            <x-slot name="actions">
                <a href="{{ route('entreprise.livraisons.index') }}" class="sd-btn-secondary">{{ __('Retour aux livraisons') }}</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('entreprise.livraisons.store') }}" class="space-y-6">
                @csrf

                <div class="sd-form-section">
                    <h3 class="text-lg font-black text-slate-950">{{ __('Informations livraison') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Choisissez le point de collecte, la date et les estimations opérationnelles.') }}</p>
                    <div class="mt-6 grid gap-5 md:grid-cols-2">
                        <div>
                            <x-input-label for="point_collecte_id" :value="__('Point de collecte')" />
                            <select id="point_collecte_id" name="point_collecte_id" required class="sd-input mt-1 block w-full">
                                <option value="">{{ __('Sélectionner') }}</option>
                                @foreach ($pointsCollecte as $point)
                                    <option value="{{ $point->id }}" @selected(old('point_collecte_id') == $point->id)>{{ $point->nom }} - {{ $point->ville }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('point_collecte_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="date_livraison" :value="__('Date livraison')" />
                            <x-text-input id="date_livraison" name="date_livraison" type="date" class="sd-input mt-1 block w-full" :value="old('date_livraison')" />
                            <x-input-error :messages="$errors->get('date_livraison')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="livreur_id" :value="__('Livreur')" />
                            <select id="livreur_id" name="livreur_id" class="sd-input mt-1 block w-full">
                                <option value="">{{ __('Affecter plus tard') }}</option>
                                @foreach ($livreurs as $livreur)
                                    <option value="{{ $livreur->id }}" @selected(old('livreur_id') == $livreur->id)>{{ $livreur->user->name }} - {{ $livreur->statut }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('livreur_id')" class="mt-2" />
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <x-input-label for="distance" :value="__('Distance estimée')" />
                                <x-text-input id="distance" name="distance" type="number" step="0.01" min="0" class="sd-input mt-1 block w-full" :value="old('distance')" />
                                <x-input-error :messages="$errors->get('distance')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="temps_estime" :value="__('Temps estimé')" />
                                <x-text-input id="temps_estime" name="temps_estime" type="number" min="0" class="sd-input mt-1 block w-full" :value="old('temps_estime')" />
                                <x-input-error :messages="$errors->get('temps_estime')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sd-form-section" x-data="{ colis: @js(old('colis', [['client_id' => '', 'poids' => '', 'type' => '', 'description' => '']])) }">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-black text-slate-950">{{ __('Colis') }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ __('Ajoutez un ou plusieurs colis à cette livraison.') }}</p>
                        </div>
                        <button type="button" @click="colis.push({client_id: '', poids: '', type: '', description: ''})" class="sd-btn-secondary">
                            {{ __('Ajouter un colis') }}
                        </button>
                    </div>

                    <x-input-error :messages="$errors->get('colis')" class="mt-2" />

                    <div class="mt-5 space-y-5">
                        <template x-for="(item, index) in colis" :key="index">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                                <div class="flex items-center justify-between">
                                    <p class="font-black text-slate-950"><span>{{ __('Colis') }}</span> <span x-text="index + 1"></span></p>
                                    <button type="button" x-show="colis.length > 1" @click="colis.splice(index, 1)" class="text-sm font-bold text-rose-600 hover:text-rose-800">
                                        {{ __('Retirer') }}
                                    </button>
                                </div>
                                <div class="mt-4 grid gap-4 md:grid-cols-2">
                                    <div>
                                        <x-input-label :value="__('Client')" />
                                        <select x-bind:name="`colis[${index}][client_id]`" x-model="item.client_id" required class="sd-input mt-1 block w-full">
                                            <option value="">{{ __('Sélectionner') }}</option>
                                            @foreach ($clients as $client)
                                                <option value="{{ $client->id }}">{{ $client->user->name }} - {{ $client->ville ?? 'Ville non définie' }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <x-input-label :value="__('Poids')" />
                                        <x-text-input x-bind:name="`colis[${index}][poids]`" x-model="item.poids" type="number" step="0.01" min="0" class="sd-input mt-1 block w-full" />
                                    </div>
                                    <div>
                                        <x-input-label :value="__('Type')" />
                                        <x-text-input x-bind:name="`colis[${index}][type]`" x-model="item.type" class="sd-input mt-1 block w-full" />
                                    </div>
                                    <div>
                                        <x-input-label :value="__('Description')" />
                                        <textarea x-bind:name="`colis[${index}][description]`" x-model="item.description" rows="2" class="sd-input mt-1 block w-full"></textarea>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('entreprise.livraisons.index') }}" class="sd-btn-secondary">{{ __('Annuler') }}</a>
                    <button class="sd-btn-primary">{{ __('Créer la livraison') }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
