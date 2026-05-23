<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ __('Suivi colis') }} - {{ config('app.name', 'Smart Delivery') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-950 font-sans antialiased">
        <main class="relative min-h-screen overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(79,70,229,0.32),transparent_34rem),radial-gradient(circle_at_85%_10%,rgba(16,185,129,0.24),transparent_30rem),linear-gradient(135deg,#020617,#0f172a_58%,#111827)]"></div>
            <div class="absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-white/10 to-transparent"></div>

            <div class="relative mx-auto flex min-h-screen max-w-7xl items-center px-4 py-12 sm:px-6 lg:px-8">
                <div class="grid w-full items-center gap-10 lg:grid-cols-[1.05fr_0.95fr]">
                    <section class="text-white">
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-sm font-black text-indigo-700 shadow-xl shadow-indigo-950/20">SD</span>
                            <span>
                                <span class="block text-xl font-black tracking-tight">Smart Delivery</span>
                                <span class="block text-xs font-bold uppercase tracking-wide text-indigo-200">Tracking public</span>
                            </span>
                        </a>

                        <div class="mt-12">
                            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-black uppercase tracking-wide text-emerald-200 backdrop-blur">
                                <span class="sd-live-dot"></span>
                                Suivi GPS et ETA
                            </span>
                            <h1 class="mt-6 max-w-2xl text-4xl font-black tracking-tight sm:text-6xl">
                                Suivez votre colis en temps réel.
                            </h1>
                            <p class="mt-5 max-w-xl text-base font-medium leading-8 text-slate-300">
                                Entrez votre code de suivi pour visualiser le statut, l’ETA, le risque de retard et la dernière position GPS disponible.
                            </p>
                        </div>

                        <div class="mt-10 grid gap-3 sm:grid-cols-3">
                            @foreach ([['ETA', 'Arrivée estimée'], ['GPS', 'Position live'], ['IA', 'Retard prédit']] as $item)
                                <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                                    <p class="text-xs font-black uppercase tracking-wide text-indigo-200">{{ $item[0] }}</p>
                                    <p class="mt-2 font-black text-white">{{ $item[1] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="rounded-[2rem] border border-white/15 bg-white/95 p-6 shadow-2xl shadow-black/30 backdrop-blur sm:p-8">
                        <div class="rounded-3xl bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900 p-5 text-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-black uppercase tracking-wide text-indigo-200">Recherche colis</p>
                                    <h2 class="mt-1 text-2xl font-black">Suivre un colis</h2>
                                </div>
                                <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-black text-emerald-200 ring-1 ring-emerald-300/20">Live</span>
                            </div>
                        </div>

                        <form method="GET" action="{{ route('tracking.form') }}" class="mt-6 space-y-5" onsubmit="event.preventDefault(); const code = document.getElementById('code_suivi').value.trim(); if (code) window.location.href = '{{ url('/tracking') }}/' + encodeURIComponent(code);">
                            <div>
                                <x-input-label for="code_suivi" :value="__('Code de suivi')" class="text-sm font-black text-slate-700" />
                                <x-text-input id="code_suivi" name="code_suivi" class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition focus:border-indigo-500 focus:bg-white focus:ring-indigo-500" :value="old('code_suivi')" placeholder="SD-2026-0001" required />
                                <x-input-error :messages="$errors->get('code_suivi')" class="mt-2 rounded-xl bg-red-50 px-3 py-2 text-sm font-semibold text-red-600" />
                            </div>

                            <button type="submit" class="sd-btn-primary w-full py-3.5">
                                {{ __('Rechercher le colis') }}
                            </button>
                        </form>

                        <div class="mt-6 rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">Exemple démo</p>
                            <p class="mt-1 text-sm font-semibold text-slate-700">Essayez un code seedé comme <span class="font-black text-slate-950">SD-2026-0001</span>.</p>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </body>
</html>
