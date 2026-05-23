<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Smart Delivery') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="min-h-screen overflow-hidden bg-slate-950">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(16,185,129,0.22),transparent_34%),radial-gradient(circle_at_80%_10%,rgba(99,102,241,0.28),transparent_30%),linear-gradient(135deg,#020617,#0f172a_48%,#111827)]"></div>
            <div class="absolute inset-x-0 top-0 h-32 bg-gradient-to-b from-white/10 to-transparent"></div>

            <main class="relative mx-auto flex min-h-screen w-full max-w-7xl items-center px-4 py-8 sm:px-6 lg:px-8">
                <div class="grid w-full overflow-hidden rounded-[2rem] border border-white/10 bg-white/95 shadow-2xl shadow-black/30 backdrop-blur lg:grid-cols-[1.05fr_0.95fr]">
                    <section class="order-2 hidden bg-slate-950 p-8 text-white lg:order-1 lg:flex lg:flex-col lg:justify-between xl:p-10">
                        <div>
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-slate-950 shadow-lg">
                                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M4 14.5 9.5 9l3.5 3.5L20 5.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5 19h14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xl font-black tracking-tight">Smart Delivery</p>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-emerald-300">Logistique intelligente</p>
                                </div>
                            </a>

                            <div class="mt-12">
                                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-300/30 bg-emerald-400/10 px-4 py-2 text-xs font-black uppercase tracking-wide text-emerald-200">
                                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-300"></span>
                                    Suivi en direct
                                </span>
                                <h1 class="mt-5 max-w-xl text-4xl font-black leading-tight tracking-tight xl:text-5xl">
                                    Pilotez vos livraisons avec précision, visibilité et intelligence.
                                </h1>
                                <p class="mt-5 max-w-lg text-sm leading-7 text-slate-300">
                                    Une expérience moderne pour les entreprises, livreurs, clients et administrateurs : ETA, GPS, itinéraires optimisés et retards prédits.
                                </p>
                            </div>

                            <div class="mt-10 rounded-3xl border border-white/10 bg-white/10 p-5 shadow-2xl backdrop-blur">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Tournée active</p>
                                        <p class="mt-1 text-lg font-black">SD-ETA-247</p>
                                    </div>
                                    <span class="rounded-full bg-purple-400/15 px-3 py-1 text-xs font-black text-purple-200 ring-1 ring-purple-300/20">En route</span>
                                </div>

                                <div class="mt-5 rounded-2xl bg-white p-4 text-slate-900">
                                    <div class="grid grid-cols-3 gap-3">
                                        <div class="rounded-2xl bg-indigo-50 p-3">
                                            <p class="text-[11px] font-bold text-indigo-700">ETA</p>
                                            <p class="mt-1 text-lg font-black">14:35</p>
                                        </div>
                                        <div class="rounded-2xl bg-emerald-50 p-3">
                                            <p class="text-[11px] font-bold text-emerald-700">GPS</p>
                                            <p class="mt-1 text-lg font-black">Live</p>
                                        </div>
                                        <div class="rounded-2xl bg-amber-50 p-3">
                                            <p class="text-[11px] font-bold text-amber-700">Retard</p>
                                            <p class="mt-1 text-lg font-black">Faible</p>
                                        </div>
                                    </div>

                                    <div class="mt-5 h-36 rounded-2xl bg-[linear-gradient(90deg,#e2e8f0_1px,transparent_1px),linear-gradient(#e2e8f0_1px,transparent_1px)] bg-[size:24px_24px] p-4">
                                        <div class="relative h-full">
                                            <div class="absolute left-2 top-3 h-4 w-4 rounded-full bg-indigo-600 ring-8 ring-indigo-100"></div>
                                            <div class="absolute bottom-3 right-4 h-4 w-4 rounded-full bg-emerald-500 ring-8 ring-emerald-100"></div>
                                            <svg class="absolute inset-0 h-full w-full" viewBox="0 0 320 140" fill="none">
                                                <path d="M22 25 C80 20 92 102 152 78 C216 52 226 120 292 108" stroke="#4f46e5" stroke-width="7" stroke-linecap="round" stroke-dasharray="12 10"/>
                                            </svg>
                                        </div>
                                    </div>

                                    <div class="mt-5">
                                        <div class="flex justify-between text-xs font-black text-slate-500">
                                            <span>Progression route</span>
                                            <span>68%</span>
                                        </div>
                                        <div class="mt-2 h-2 rounded-full bg-slate-100">
                                            <div class="h-full w-[68%] rounded-full bg-gradient-to-r from-indigo-500 to-emerald-500"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-10 grid gap-3 text-sm text-slate-300 sm:grid-cols-2">
                            @foreach (['Suivi GPS en temps réel', 'ETA intelligente', 'Optimisation des itinéraires', 'Prédiction des retards', 'Notifications clients', 'Tableaux de bord professionnels'] as $benefit)
                                <div class="flex items-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-3 py-2">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                                    <span class="font-semibold">{{ $benefit }}</span>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="order-1 flex min-h-[620px] flex-col justify-center bg-white px-5 py-8 sm:px-8 lg:order-2 xl:px-12">
                        <div class="mx-auto w-full max-w-md">
                            <div class="mb-8 flex items-center justify-between lg:hidden">
                                <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-950 text-white">SD</span>
                                    <span class="text-lg font-black text-slate-950">Smart Delivery</span>
                                </a>
                            </div>

                            {{ $slot }}
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </body>
</html>
