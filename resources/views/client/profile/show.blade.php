<x-app-layout>
    <x-slot name="header">
        <x-page-header
            title="Profil client"
            subtitle="Vos informations personnelles et préférences de livraison."
            badge="Compte client"
        >
            <x-slot name="actions">
                <a href="{{ route('profile.edit') }}" class="rounded-xl bg-slate-950 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700">Modifier le profil</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="sd-shell grid gap-6 py-8 lg:grid-cols-[1fr_0.8fr]">
        <section class="sd-panel p-6">
            <div class="flex items-center gap-4">
                <div class="flex h-16 w-16 items-center justify-center rounded-3xl bg-indigo-600 text-xl font-black text-white shadow-lg shadow-indigo-200">
                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="text-2xl font-black text-slate-950">{{ $user->name }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ $user->email }}</p>
                </div>
            </div>

            <dl class="mt-8 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200">
                    <dt class="text-xs font-bold uppercase text-slate-500">Téléphone</dt>
                    <dd class="mt-1 font-black text-slate-950">{{ $user->phone ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200">
                    <dt class="text-xs font-bold uppercase text-slate-500">Ville</dt>
                    <dd class="mt-1 font-black text-slate-950">{{ $client->ville ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200 sm:col-span-2">
                    <dt class="text-xs font-bold uppercase text-slate-500">Adresse principale</dt>
                    <dd class="mt-1 font-black text-slate-950">{{ $client->adresse ?? 'Adresse non définie' }}</dd>
                </div>
            </dl>
        </section>

        <section class="space-y-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-kpi-card label="Livraisons totales" :value="$totalDeliveries" hint="Livraisons liées à vos colis" tone="indigo" icon="L" />
                <x-kpi-card label="Colis reçus" :value="$client->colis->where('statut', 'livre')->count()" hint="Historique client" tone="emerald" icon="OK" />
            </div>

            <div class="sd-panel p-6">
                <h3 class="text-lg font-bold text-slate-950">Activité récente</h3>
                <div class="mt-4 space-y-2">
                    @forelse ($latestActivity as $activity)
                        <x-activity-item :title="$activity->message" :meta="$activity->date_envoi?->diffForHumans()" :tone="$activity->lu ? 'indigo' : 'amber'" />
                    @empty
                        <x-empty-state class="p-6" title="Aucune activité" message="Votre activité de livraison apparaîtra ici." icon="A" />
                    @endforelse
                </div>
            </div>

            <div class="sd-panel p-6">
                <h3 class="text-lg font-bold text-slate-950">Adresses préférées</h3>
                <div class="mt-4 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4">
                    <p class="font-bold text-slate-950">{{ $client->adresse ?? 'Adresse principale à renseigner' }}</p>
                    <p class="mt-1 text-sm text-slate-500">{{ $client->ville ?? 'Ville non définie' }}</p>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
