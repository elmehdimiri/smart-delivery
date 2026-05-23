<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Smart Delivery - Optimisation intelligente des livraisons</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-950 font-sans text-slate-900 antialiased">
        <div class="min-h-screen overflow-hidden bg-[radial-gradient(circle_at_top_left,#4f46e5_0,transparent_32rem),radial-gradient(circle_at_80%_10%,#14b8a6_0,transparent_28rem),linear-gradient(180deg,#020617,#0f172a_34%,#f8fafc_34%)]">
            <header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/75 backdrop-blur-xl">
                <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <a href="#accueil" class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-sm font-black text-indigo-700 shadow-lg shadow-indigo-500/20">SD</span>
                        <span class="text-lg font-black tracking-tight text-white">Smart Delivery</span>
                    </a>

                    <div class="hidden items-center gap-6 text-sm font-semibold text-slate-300 lg:flex">
                        <a href="#accueil" class="transition hover:text-white">Accueil</a>
                        <a href="#fonctionnalites" class="transition hover:text-white">Fonctionnalités</a>
                        <a href="#modules" class="transition hover:text-white">Modules</a>
                        <a href="{{ route('tracking.form') }}" class="transition hover:text-white">Suivi colis</a>
                        @guest
                            <a href="{{ route('login') }}" class="transition hover:text-white">Connexion</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="transition hover:text-white">Inscription</a>
                            @endif
                        @endguest
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('tracking.form') }}" class="hidden rounded-full border border-white/15 px-4 py-2 text-sm font-bold text-white transition hover:bg-white/10 sm:inline-flex">Suivre un colis</a>
                        @auth
                            <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}" class="rounded-full bg-white px-4 py-2 text-sm font-bold text-slate-950 shadow-lg shadow-white/10 transition hover:bg-indigo-50">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-full bg-white px-4 py-2 text-sm font-bold text-slate-950 shadow-lg shadow-white/10 transition hover:bg-indigo-50">Se connecter</a>
                        @endauth
                    </div>
                </nav>
            </header>

            <main id="accueil">
                <section class="mx-auto grid max-w-7xl items-center gap-12 px-4 pb-20 pt-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:pb-28 lg:pt-24">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold text-indigo-100 backdrop-blur">
                            <span class="relative flex h-2.5 w-2.5"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span><span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400"></span></span>
                            Plateforme logistique intelligente
                        </div>
                        <h1 class="mt-8 max-w-4xl text-4xl font-black tracking-tight text-white sm:text-6xl">
                            Optimisez vos tournées de livraison avec intelligence
                        </h1>
                        <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">
                            Une plateforme web intelligente pour gérer les livraisons, suivre les livreurs en temps réel, estimer les retards et améliorer la performance logistique.
                        </p>
                        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                            @auth
                                <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-6 py-3 text-sm font-black text-slate-950 shadow-xl shadow-indigo-950/20 transition hover:-translate-y-0.5 hover:bg-indigo-50">Commencer maintenant</a>
                            @else
                                <a href="{{ Route::has('register') ? route('register') : route('login') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-6 py-3 text-sm font-black text-slate-950 shadow-xl shadow-indigo-950/20 transition hover:-translate-y-0.5 hover:bg-indigo-50">Commencer maintenant</a>
                            @endauth
                            <a href="{{ route('tracking.form') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 px-6 py-3 text-sm font-black text-white transition hover:-translate-y-0.5 hover:bg-white/10">Suivre un colis</a>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="rounded-3xl border border-white/15 bg-white/10 p-4 shadow-2xl shadow-indigo-950/30 backdrop-blur-xl">
                            <div class="rounded-2xl bg-white p-5 shadow-xl">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-500">Livraison #SD-2048</p>
                                        <h2 class="mt-1 text-xl font-black text-slate-950">Casablanca → Rabat</h2>
                                    </div>
                                    <span class="inline-flex items-center gap-2 rounded-full bg-purple-50 px-3 py-1 text-xs font-black text-purple-700 ring-1 ring-purple-100">
                                        <span class="h-2 w-2 animate-pulse rounded-full bg-purple-500"></span>
                                        En route
                                    </span>
                                </div>

                                <div class="mt-5 grid gap-3 sm:grid-cols-3">
                                    <div class="rounded-2xl bg-indigo-50 p-4">
                                        <p class="text-xs font-bold text-indigo-700">ETA</p>
                                        <p class="mt-1 text-lg font-black text-slate-950">14:35</p>
                                    </div>
                                    <div class="rounded-2xl bg-emerald-50 p-4">
                                        <p class="text-xs font-bold text-emerald-700">GPS</p>
                                        <p class="mt-1 text-lg font-black text-slate-950">Live</p>
                                    </div>
                                    <div class="rounded-2xl bg-amber-50 p-4">
                                        <p class="text-xs font-bold text-amber-700">Risque</p>
                                        <p class="mt-1 text-lg font-black text-slate-950">Faible</p>
                                    </div>
                                </div>

                                <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                    <div class="relative h-56 overflow-hidden rounded-xl bg-[linear-gradient(90deg,#e2e8f0_1px,transparent_1px),linear-gradient(#e2e8f0_1px,transparent_1px)] bg-[size:28px_28px]">
                                        <div class="absolute left-8 top-10 h-4 w-4 rounded-full bg-indigo-600 ring-8 ring-indigo-100"></div>
                                        <div class="absolute bottom-10 right-10 h-4 w-4 rounded-full bg-emerald-500 ring-8 ring-emerald-100"></div>
                                        <svg class="absolute inset-0 h-full w-full" viewBox="0 0 420 240" fill="none">
                                            <path d="M48 58 C130 48 150 154 220 132 C292 110 310 192 372 186" stroke="#4f46e5" stroke-width="8" stroke-linecap="round" stroke-dasharray="14 12"/>
                                        </svg>
                                        <div class="absolute left-6 bottom-5 rounded-full bg-white/90 px-3 py-1 text-xs font-bold text-slate-700 shadow">Progression 68%</div>
                                    </div>
                                </div>

                                <div class="mt-5">
                                    <div class="flex justify-between text-xs font-bold text-slate-500"><span>Route optimisée</span><span>68%</span></div>
                                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full w-[68%] rounded-full bg-gradient-to-r from-indigo-500 to-emerald-500"></div></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mx-auto my-10 max-w-7xl rounded-[2rem] bg-white/95 px-4 py-10 shadow-sm ring-1 ring-slate-200/70 sm:px-6 lg:px-8">
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ([
                            ['Suivi GPS', 'Positions livreur actualisées et exploitables en temps réel.'],
                            ['ETA intelligente', 'Arrivée estimée selon distance, statut et contexte.'],
                            ['Optimisation d’itinéraire', 'Calcul de trajet et durée estimée sans API payante.'],
                            ['Prédiction des retards', 'Détection automatique des risques opérationnels.'],
                        ] as [$title, $text])
                            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-50 text-lg font-black text-indigo-700">✓</div>
                                <h3 class="mt-5 text-lg font-black text-slate-950">{{ $title }}</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $text }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section id="fonctionnalites" class="mx-auto my-10 max-w-7xl rounded-[2rem] bg-white/95 px-4 py-20 shadow-sm ring-1 ring-slate-200/70 sm:px-6 lg:px-8">
                    <div class="max-w-3xl">
                        <p class="text-sm font-black uppercase tracking-wide text-indigo-700">Fonctionnalités</p>
                        <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">Tout le cycle de livraison dans une seule plateforme.</h2>
                    </div>
                    <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ([
                            ['Gestion des livraisons', 'Créer, affecter et suivre chaque demande.'],
                            ['Suivi en temps réel', 'GPS, ETA et statut visibles instantanément.'],
                            ['Notifications clients', 'Messages automatiques aux étapes clés.'],
                            ['Statistiques avancées', 'KPI, volumes, retards et performance.'],
                            ['Espace entreprise', 'Demandes, colis, historique et tracking.'],
                            ['Espace livreur', 'Tournées, workflow et mise à jour GPS.'],
                            ['Espace administrateur', 'Supervision complète de la plateforme.'],
                            ['Tracking public', 'Recherche colis par code de suivi.'],
                        ] as [$title, $text])
                            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-indigo-200 hover:bg-indigo-50/40">
                                <h3 class="font-black text-slate-950">{{ $title }}</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $text }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section id="modules" class="bg-slate-950 py-20 text-white">
                    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div class="max-w-3xl">
                            <p class="text-sm font-black uppercase tracking-wide text-emerald-300">Modules</p>
                            <h2 class="mt-3 text-3xl font-black tracking-tight text-white sm:text-4xl">Un espace pour chaque acteur logistique.</h2>
                        </div>
                        <div class="mt-10 grid gap-5 lg:grid-cols-4">
                            @foreach ([
                                ['Entreprise', 'Créer des livraisons, ajouter les colis, choisir les points de collecte et suivre les statuts.'],
                                ['Livreur', 'Consulter les tournées assignées, mettre à jour le statut et partager la position GPS.'],
                                ['Client', 'Suivre le colis avec un code, consulter l’ETA et confirmer la réception.'],
                                ['Administrateur', 'Superviser les utilisateurs, livreurs, entreprises, statistiques et retards prédits.'],
                            ] as [$title, $text])
                                <div class="rounded-3xl border border-white/10 bg-white/10 p-6 backdrop-blur transition hover:-translate-y-1 hover:bg-white/15">
                                    <h3 class="text-xl font-black text-white">{{ $title }}</h3>
                                    <p class="mt-3 text-sm leading-6 text-slate-200">{{ $text }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section class="mx-auto my-10 max-w-7xl rounded-[2rem] bg-white/95 px-4 py-20 shadow-sm ring-1 ring-slate-200/70 sm:px-6 lg:px-8">
                    <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                        <div>
                            <p class="text-sm font-black uppercase tracking-wide text-indigo-600">Workflow</p>
                            <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">De la demande à la réception, chaque étape est maîtrisée.</h2>
                        </div>
                        <div class="space-y-4">
                            @foreach (['Création de la livraison', 'Affectation au livreur', 'Suivi GPS et ETA', 'Confirmation de réception'] as $index => $step)
                                <div class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-indigo-600 font-black text-white">{{ $index + 1 }}</div>
                                    <div>
                                        <h3 class="font-black text-slate-950">{{ $step }}</h3>
                                        <p class="mt-1 text-sm text-slate-600">Processus contrôlé avec historique, notifications et visibilité en temps réel.</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                    <div class="rounded-3xl bg-gradient-to-br from-indigo-700 via-slate-900 to-slate-950 p-8 text-white shadow-2xl shadow-indigo-200 sm:p-10">
                        <p class="text-sm font-black uppercase tracking-wide text-indigo-100">Intelligence & technologie</p>
                        <h2 class="mt-3 text-3xl font-black text-white">Laravel, MySQL, Tailwind CSS, Leaflet/OpenStreetMap, ETA et prédiction des retards.</h2>
                        <div class="mt-8 flex flex-wrap gap-3">
                            @foreach (['Laravel', 'MySQL', 'Tailwind CSS', 'Leaflet/OpenStreetMap', 'ETA', 'Prédiction des retards'] as $tech)
                                <span class="rounded-full bg-white/10 px-4 py-2 text-sm font-bold text-white ring-1 ring-white/15">{{ $tech }}</span>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section class="mx-auto my-10 max-w-5xl rounded-[2rem] bg-white/95 px-4 py-20 text-center shadow-sm ring-1 ring-slate-200/70 sm:px-6 lg:px-8">
                    <h2 class="text-3xl font-black tracking-tight text-slate-950 sm:text-5xl">Prêt à digitaliser la gestion des livraisons ?</h2>
                    <p class="mx-auto mt-5 max-w-2xl text-slate-600">Smart Delivery transforme les opérations de livraison en une expérience claire, mesurable et intelligente.</p>
                    <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                        @auth
                            <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}" class="rounded-xl bg-slate-950 px-6 py-3 text-sm font-black text-white transition hover:-translate-y-0.5">Dashboard</a>
                        @else
                            <a href="{{ Route::has('register') ? route('register') : route('login') }}" class="rounded-xl bg-slate-950 px-6 py-3 text-sm font-black text-white transition hover:-translate-y-0.5">Créer un compte</a>
                        @endauth
                        <a href="{{ route('tracking.form') }}" class="rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-black text-slate-800 transition hover:-translate-y-0.5 hover:bg-slate-50">Suivre un colis</a>
                    </div>
                </section>
            </main>

            <footer class="border-t border-slate-200 bg-white">
                <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 text-sm text-slate-600 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                    <div>
                        <p class="font-black text-slate-950">Smart Delivery</p>
                        <p>Projet de fin d’année - EMSI 2025/2026</p>
                    </div>
                    <div class="flex flex-wrap gap-4 font-semibold">
                        @guest
                            <a href="{{ route('login') }}" class="hover:text-indigo-700">Connexion</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="hover:text-indigo-700">Inscription</a>
                            @endif
                        @endguest
                        <a href="{{ route('tracking.form') }}" class="hover:text-indigo-700">Tracking</a>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
