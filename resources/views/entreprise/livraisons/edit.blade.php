<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="'Modifier livraison #'.$livraison->id" subtitle="Ajustez les informations, l’ETA, le statut et les colis." badge="Entreprise" />
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('entreprise.livraisons.update', $livraison) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="sd-form-section">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Informations livraison') }}</h3>
                    <div class="mt-6 grid gap-5 md:grid-cols-2">
                        <div>
                            <x-input-label for="point_collecte_id" :value="__('Point de collecte')" />
                            <select id="point_collecte_id" name="point_collecte_id" required class="sd-input mt-1 block w-full">
                                @foreach ($pointsCollecte as $point)
                                    <option value="{{ $point->id }}" @selected(old('point_collecte_id', $livraison->point_collecte_id) == $point->id)>{{ $point->nom }} - {{ $point->ville }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('point_collecte_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="date_livraison" :value="__('Date livraison')" />
                            <x-text-input id="date_livraison" name="date_livraison" type="date" class="sd-input mt-1 block w-full" :value="old('date_livraison', $livraison->date_livraison?->format('Y-m-d'))" />
                            <x-input-error :messages="$errors->get('date_livraison')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="livreur_id" :value="__('Livreur')" />
                            <select id="livreur_id" name="livreur_id" class="sd-input mt-1 block w-full">
                                <option value="">{{ __('Non assigne') }}</option>
                                @foreach ($livreurs as $livreur)
                                    <option value="{{ $livreur->id }}" @selected(old('livreur_id', $livraison->livreur_id) == $livreur->id)>{{ $livreur->user->name }} - {{ $livreur->statut }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('livreur_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="statut" :value="__('Statut')" />
                            <select id="statut" name="statut" required class="sd-input mt-1 block w-full">
                                @foreach ($statuts as $key => $label)
                                    <option value="{{ $key }}" @selected(old('statut', $livraison->statut) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('statut')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="distance" :value="__('Distance')" />
                            <x-text-input id="distance" name="distance" type="number" step="0.01" min="0" class="sd-input mt-1 block w-full" :value="old('distance', $livraison->distance)" />
                            <x-input-error :messages="$errors->get('distance')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="temps_estime" :value="__('Temps estime')" />
                            <x-text-input id="temps_estime" name="temps_estime" type="number" min="0" class="sd-input mt-1 block w-full" :value="old('temps_estime', $livraison->temps_estime)" />
                            <x-input-error :messages="$errors->get('temps_estime')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="eta" :value="__('ETA')" />
                            <x-text-input id="eta" name="eta" type="datetime-local" class="sd-input mt-1 block w-full" :value="old('eta', $livraison->eta?->format('Y-m-d\\TH:i'))" />
                            <x-input-error :messages="$errors->get('eta')" class="mt-2" />
                        </div>

                        <label class="flex items-center gap-3 pt-7">
                            <input type="checkbox" name="retard_predit" value="1" @checked(old('retard_predit', $livraison->retard_predit)) class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="text-sm font-medium text-gray-700">{{ __('Retard predit') }}</span>
                        </label>
                    </div>
                </div>

                <div class="sd-form-section">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Colis existants') }}</h3>
                    <div class="mt-5 space-y-5">
                        @foreach ($livraison->colis as $index => $colis)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                                <input type="hidden" name="colis[{{ $index }}][id]" value="{{ $colis->id }}">
                                <div class="flex items-center justify-between">
                                    <p class="font-semibold text-gray-900">{{ $colis->code_suivi }}</p>
                                    <span class="text-sm text-gray-500">{{ $colis->statut }}</span>
                                </div>
                                <div class="mt-4 grid gap-4 md:grid-cols-2">
                                    <div>
                                        <x-input-label :value="__('Client')" />
                                        <select name="colis[{{ $index }}][client_id]" required class="sd-input mt-1 block w-full">
                                            @foreach ($clients as $client)
                                                <option value="{{ $client->id }}" @selected(old("colis.$index.client_id", $colis->client_id) == $client->id)>{{ $client->user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <x-input-label :value="__('Poids')" />
                                        <x-text-input name="colis[{{ $index }}][poids]" type="number" step="0.01" min="0" class="sd-input mt-1 block w-full" :value="old('colis.'.$index.'.poids', $colis->poids)" />
                                    </div>
                                    <div>
                                        <x-input-label :value="__('Type')" />
                                        <x-text-input name="colis[{{ $index }}][type]" class="sd-input mt-1 block w-full" :value="old('colis.'.$index.'.type', $colis->type)" />
                                    </div>
                                    <div>
                                        <x-input-label :value="__('Description')" />
                                        <textarea name="colis[{{ $index }}][description]" rows="2" class="sd-input mt-1 block w-full">{{ old('colis.'.$index.'.description', $colis->description) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('entreprise.livraisons.show', $livraison) }}" class="sd-btn-secondary">{{ __('Annuler') }}</a>
                    <button class="sd-btn-primary">{{ __('Enregistrer') }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
