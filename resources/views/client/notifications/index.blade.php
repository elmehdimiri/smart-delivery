<x-app-layout>
    <x-slot name="header">
        <x-page-header
            title="Centre de notifications"
            subtitle="Alertes de livraison, ETA, retards prédits et confirmations."
            badge="Alertes client"
        >
            <x-slot name="actions">
                @if ($unreadCount > 0)
                    <form method="POST" action="{{ route('client.notifications.read-all') }}">
                        @csrf
                        @method('PATCH')
                        <button class="rounded-xl bg-slate-950 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700">Tout marquer lu</button>
                    </form>
                @endif
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="sd-shell py-8" x-data="{
        unread: @js($unreadCount),
        async refresh() {
            try {
                const response = await fetch(@js(route('client.notifications.index')), { headers: { 'Accept': 'application/json' } });
                const data = await response.json();
                this.unread = data.unread_count;
            } catch (error) {}
        }
    }" x-init="setInterval(() => { if (!document.hidden) refresh() }, 10000)">
        <div class="mb-6 grid gap-4 md:grid-cols-3">
            <div class="sd-card p-5">
                <p class="text-sm font-semibold text-slate-500">Non lues</p>
                <p class="mt-2 text-3xl font-black text-slate-950" x-text="unread">{{ $unreadCount }}</p>
            </div>
            <div class="sd-card p-5 md:col-span-2">
                <div class="flex items-center gap-3">
                    <span class="sd-live-dot"></span>
                    <div>
                        <p class="font-black text-slate-950">Actualisation automatique</p>
                        <p class="mt-1 text-sm text-slate-500">Le badge non lu se rafraîchit toutes les 10 secondes pendant que la page est active.</p>
                    </div>
                </div>
            </div>
        </div>

        @if (session('status'))
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('status') }}</div>
        @endif

        @if ($notifications->isEmpty())
            <x-empty-state title="Aucune notification" message="Les alertes ETA, retard et livraison apparaîtront ici." icon="N" />
        @else
            <div class="sd-panel overflow-hidden">
                <div class="divide-y divide-slate-100">
                    @foreach ($notifications as $notification)
                        <div class="flex flex-col gap-4 p-5 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex gap-4">
                                <div class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl {{ $notification->lu ? 'bg-slate-100 text-slate-500' : 'bg-amber-100 text-amber-700' }} font-black">
                                    {{ $notification->lu ? 'L' : '!' }}
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-bold text-slate-950">{{ $notification->message }}</p>
                                        @unless ($notification->lu)
                                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-black text-amber-700 ring-1 ring-amber-200">Non lue</span>
                                        @endunless
                                    </div>
                                    <p class="mt-1 text-sm text-slate-500">{{ $notification->date_envoi?->diffForHumans() ?? $notification->created_at?->diffForHumans() }}</p>
                                    @if ($notification->livraison)
                                        <a href="{{ route('client.livraisons.show', $notification->livraison) }}" class="mt-2 inline-flex text-sm font-bold text-indigo-700 hover:text-indigo-900">Voir la livraison</a>
                                    @endif
                                </div>
                            </div>

                            @unless ($notification->lu)
                                <form method="POST" action="{{ route('client.notifications.read', $notification) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700 transition hover:bg-slate-50">Marquer lu</button>
                                </form>
                            @endunless
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-6">{{ $notifications->links() }}</div>
        @endif
    </div>
</x-app-layout>
