@php
    $user = Auth::user();
    $navItems = [
        ['label' => 'Dashboard', 'href' => $user->dashboardRoute(), 'active' => request()->routeIs('dashboard', 'admin.dashboard', 'entreprise.dashboard', 'livreur.dashboard', 'client.dashboard')],
    ];

    if ($user->role === 'admin') {
        $navItems = array_merge($navItems, [
            ['label' => 'Utilisateurs', 'href' => route('admin.users.index'), 'active' => request()->routeIs('admin.users.*')],
            ['label' => 'Entreprises', 'href' => route('admin.entreprises.index'), 'active' => request()->routeIs('admin.entreprises.*')],
            ['label' => 'Livreurs', 'href' => route('admin.livreurs.index'), 'active' => request()->routeIs('admin.livreurs.*')],
            ['label' => 'Livraisons', 'href' => route('admin.livraisons.index'), 'active' => request()->routeIs('admin.livraisons.*')],
            ['label' => 'Statistiques', 'href' => route('admin.statistiques.index'), 'active' => request()->routeIs('admin.statistiques.*')],
        ]);
    }

    if ($user->role === 'entreprise') {
        $navItems = array_merge($navItems, [
            ['label' => 'Livraisons', 'href' => route('entreprise.livraisons.index'), 'active' => request()->routeIs('entreprise.livraisons.index', 'entreprise.livraisons.show', 'entreprise.livraisons.edit')],
            ['label' => 'Nouvelle livraison', 'href' => route('entreprise.livraisons.create'), 'active' => request()->routeIs('entreprise.livraisons.create')],
        ]);
    }

    if ($user->role === 'livreur') {
        $navItems = array_merge($navItems, [
            ['label' => 'Mes livraisons', 'href' => route('livreur.livraisons.index'), 'active' => request()->routeIs('livreur.livraisons.*')],
            ['label' => 'Suivi GPS', 'href' => route('livreur.livraisons.index', ['statut' => 'en_route']), 'active' => request()->routeIs('livreur.livraisons.index') && request('statut') === 'en_route'],
        ]);
    }

    if ($user->role === 'client') {
        $navItems = array_merge($navItems, [
            ['label' => 'Mes colis', 'href' => route('client.livraisons.index'), 'active' => request()->routeIs('client.livraisons.*')],
            ['label' => 'Notifications', 'href' => route('client.notifications.index'), 'active' => request()->routeIs('client.notifications.*')],
            ['label' => 'Profil client', 'href' => route('client.profile.show'), 'active' => request()->routeIs('client.profile.*')],
        ]);
    }

    $roleTheme = [
        'admin' => ['mark' => 'from-indigo-600 to-violet-700', 'active' => 'bg-indigo-50 text-indigo-700 ring-indigo-100', 'hover' => 'hover:bg-indigo-50 hover:text-indigo-700', 'label' => 'Supervision'],
        'entreprise' => ['mark' => 'from-emerald-500 to-blue-600', 'active' => 'bg-emerald-50 text-emerald-700 ring-emerald-100', 'hover' => 'hover:bg-emerald-50 hover:text-emerald-700', 'label' => 'Opérations'],
        'livreur' => ['mark' => 'from-amber-400 to-sky-600', 'active' => 'bg-amber-50 text-amber-800 ring-amber-100', 'hover' => 'hover:bg-amber-50 hover:text-amber-800', 'label' => 'Mission live'],
        'client' => ['mark' => 'from-orange-500 to-violet-700', 'active' => 'bg-orange-50 text-orange-700 ring-orange-100', 'hover' => 'hover:bg-orange-50 hover:text-orange-700', 'label' => 'Tracking'],
    ][$user->role] ?? ['mark' => 'from-indigo-600 to-violet-700', 'active' => 'bg-indigo-50 text-indigo-700 ring-indigo-100', 'hover' => 'hover:bg-indigo-50 hover:text-indigo-700', 'label' => 'Plateforme'];
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-white/70 bg-white/90 shadow-sm shadow-slate-200/70 backdrop-blur-2xl">
    <div class="sd-shell">
        <div class="flex min-h-16 items-center justify-between gap-4 py-2">
            <div class="flex min-w-0 items-center gap-6">
                <a href="{{ $user->dashboardRoute() }}" class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br {{ $roleTheme['mark'] }} text-sm font-black text-white shadow-lg shadow-slate-200">SD</span>
                    <span class="hidden sm:block">
                        <span class="block text-sm font-black text-slate-950">Smart Delivery</span>
                        <span class="block text-[11px] font-bold uppercase tracking-wide text-slate-400">{{ $roleTheme['label'] }}</span>
                    </span>
                </a>

                <div class="hidden items-center gap-1 lg:flex">
                    @foreach ($navItems as $item)
                        <a href="{{ $item['href'] }}" class="rounded-full px-3.5 py-2 text-sm font-bold transition duration-200 {{ $item['active'] ? $roleTheme['active'].' ring-1' : 'text-slate-600 '.$roleTheme['hover'] }}">
                            {{ __($item['label']) }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="hidden items-center gap-3 sm:flex">
                <x-live-badge label="Plateforme active" class="shadow-sm" />

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-3 rounded-full border border-white/70 bg-white/90 px-2 py-1.5 text-sm font-bold text-slate-700 shadow-sm shadow-slate-200/80 transition hover:-translate-y-0.5 hover:border-indigo-200 hover:bg-white">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br {{ $roleTheme['mark'] }} text-xs font-black text-white">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}</span>
                            <span class="hidden md:block">{{ $user->name }}</span>
                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3">
                            <p class="text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                            <p class="text-xs text-slate-500">{{ $user->email }}</p>
                        </div>
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profil') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Deconnexion') }}</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <button @click="open = ! open" class="inline-flex items-center justify-center rounded-xl border border-white/70 bg-white/80 p-2 text-slate-500 shadow-sm transition hover:bg-white hover:text-slate-800 lg:hidden">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-transition class="border-t border-slate-100 bg-white/95 backdrop-blur-xl lg:hidden">
        <div class="sd-shell space-y-1 py-4">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}" class="block rounded-xl px-3 py-2.5 text-sm font-bold {{ $item['active'] ? $roleTheme['active'] : 'text-slate-600 hover:bg-slate-50' }}">{{ __($item['label']) }}</a>
            @endforeach
            <div class="mt-3 border-t border-slate-100 pt-3">
                <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50">{{ __('Profil') }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="block w-full rounded-xl px-3 py-2.5 text-left text-sm font-bold text-slate-600 hover:bg-slate-50">{{ __('Déconnexion') }}</button>
                </form>
            </div>
        </div>
    </div>
</nav>
