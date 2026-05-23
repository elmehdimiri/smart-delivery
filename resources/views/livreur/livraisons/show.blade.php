<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="'Livraison #'.$livraison->id" subtitle="Mission terrain, workflow, GPS et colis clients." badge="Livreur terrain">
            <x-slot name="actions">
                <a href="{{ route('livreur.livraisons.index') }}" class="sd-btn-secondary">{{ __('Retour') }}</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    @php
        $latestLat = $latestPosition?->latitude;
        $latestLng = $latestPosition?->longitude;
    @endphp

    <div class="py-10">
        <div class="sd-shell space-y-6">
            @if (session('success'))
                <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">{{ $errors->first() }}</div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="sd-panel p-6 lg:col-span-2">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Informations livraison') }}</h3>
                        @if ($livraison->statut === 'livree')
                            <span class="rounded-full bg-green-50 px-3 py-1 text-sm font-semibold text-green-700">{{ __('Livraison terminee') }}</span>
                        @else
                            <x-status-badge :status="$livraison->statut" :pulse="$livraison->statut === 'en_route'" />
                        @endif
                    </div>
                    <dl class="mt-6 grid gap-5 sm:grid-cols-2">
                        <div><dt class="text-sm text-gray-500">{{ __('Entreprise') }}</dt><dd class="mt-1 font-medium text-gray-900">{{ $livraison->entreprise->nom_entreprise }}</dd></div>
                        <div><dt class="text-sm text-gray-500">{{ __('Livreur') }}</dt><dd class="mt-1 font-medium text-gray-900">{{ $livraison->livreur->user->name }}</dd></div>
                        <div><dt class="text-sm text-gray-500">{{ __('Point collecte') }}</dt><dd class="mt-1 font-medium text-gray-900">{{ $livraison->pointCollecte?->nom ?? '-' }} - {{ $livraison->pointCollecte?->ville ?? '-' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">{{ __('Date') }}</dt><dd class="mt-1 font-medium text-gray-900">{{ $livraison->date_livraison?->format('d/m/Y') ?? '-' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">{{ __('ETA') }}</dt><dd class="mt-1 font-medium text-gray-900">{{ $livraison->eta?->format('d/m/Y H:i') ?? '-' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">{{ __('Retard predit') }}</dt><dd class="mt-1 font-medium {{ $livraison->retard_predit ? 'text-red-700' : 'text-green-700' }}">{{ $livraison->retard_predit ? 'Oui' : 'Non' }}</dd></div>
                    </dl>

                    <div class="mt-6">
                        @if ($nextTransition)
                            <form method="POST" action="{{ route('livreur.livraisons.update-status', $livraison) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="statut" value="{{ $nextTransition['status'] }}">
                                <button class="sd-btn-primary">{{ __($nextTransition['label']) }}</button>
                            </form>
                        @else
                            <p class="rounded-md bg-green-50 px-4 py-3 text-sm font-semibold text-green-700">{{ __('Livraison terminee') }}</p>
                        @endif
                    </div>
                </div>

                <div class="sd-panel p-6">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Route') }}</h3>
                    <dl class="mt-6 space-y-4">
                        <div><dt class="text-sm text-gray-500">{{ __('Distance totale') }}</dt><dd class="font-medium text-gray-900">{{ $livraison->route?->distance_totale ? $livraison->route->distance_totale.' km' : '-' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">{{ __('Temps total') }}</dt><dd class="font-medium text-gray-900">{{ $livraison->route?->temps_total ? $livraison->route->temps_total.' min' : '-' }}</dd></div>
                    </dl>
                </div>
            </div>

            <div class="sd-panel p-6">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('Chronologie') }}</h3>
                <div class="mt-5 grid gap-3 sm:grid-cols-4">
                    @foreach ($timeline as $step)
                        <div class="rounded-2xl border px-3 py-3 text-sm font-bold {{ $step['active'] ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-slate-200 bg-white text-slate-500' }}">{{ $step['label'] }}</div>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="sd-panel p-6">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Position GPS') }}</h3>
                    <form method="POST" action="{{ route('livreur.livraisons.update-position', $livraison) }}" class="mt-5 space-y-4">
                        @csrf
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <x-input-label for="latitude" :value="__('Latitude')" />
                                <x-text-input id="latitude" name="latitude" class="sd-input mt-1 block w-full" :value="old('latitude', $latestLat)" />
                            </div>
                            <div>
                                <x-input-label for="longitude" :value="__('Longitude')" />
                                <x-text-input id="longitude" name="longitude" class="sd-input mt-1 block w-full" :value="old('longitude', $latestLng)" />
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <button type="button" id="use-current-position" class="sd-btn-secondary">{{ __('Utiliser ma position actuelle') }}</button>
                            <button class="sd-btn-primary">{{ __('Mettre a jour ma position') }}</button>
                        </div>
                    </form>
                    <p id="geolocation-message" class="mt-3 text-sm text-gray-500"></p>
                </div>

                <div class="sd-panel p-6">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Experience GPS') }}</h3>
                    <p class="mt-4 text-sm text-gray-600">{{ __('Vous pouvez utiliser la position actuelle, enregistrer les coordonnees, puis laisser la carte se rafraichir automatiquement.') }}</p>
                    <p class="mt-4 text-sm font-semibold text-gray-900">{{ __('Position actuelle') }}: {{ $latestLat && $latestLng ? $latestLat.', '.$latestLng : 'Aucune position' }}</p>
                </div>
            </div>

            <x-delivery-map :livraison="$livraison" :latest-position="$latestPosition" :poll-url="route('livreur.livraisons.latest-position', $livraison)" :title="__('Carte live de tournee')" />

            <div class="sd-table-wrap">
                <div class="p-6"><h3 class="text-lg font-semibold text-gray-900">{{ __('Colis et clients') }}</h3></div>
                <div class="overflow-x-auto">
                    <table class="sd-table">
                        <thead>
                            <tr>
                                @foreach (['Code suivi', 'Client', 'Telephone', 'Ville', 'Statut'] as $heading)
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __($heading) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($livraison->colis as $colis)
                                <tr>
                                    <td class="px-4 py-4 text-sm font-semibold text-gray-900">{{ $colis->code_suivi }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $colis->client->user->name }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $colis->client->user->phone ?? '-' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $colis->client->ville ?? '-' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600"><x-status-badge :status="$colis->statut" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('use-current-position')?.addEventListener('click', () => {
            const message = document.getElementById('geolocation-message');

            if (!navigator.geolocation) {
                message.textContent = 'La geolocalisation nest pas supportee par ce navigateur.';
                return;
            }

            navigator.geolocation.getCurrentPosition((position) => {
                document.getElementById('latitude').value = position.coords.latitude.toFixed(7);
                document.getElementById('longitude').value = position.coords.longitude.toFixed(7);
                message.textContent = 'Position detectee. Vous pouvez enregistrer.';
            }, () => {
                message.textContent = 'Impossible de recuperer votre position.';
            });
        });
    </script>
</x-app-layout>
