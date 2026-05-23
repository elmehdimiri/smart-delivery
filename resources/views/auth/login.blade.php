<x-guest-layout>
    <div class="mb-8">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 transition hover:text-indigo-700">
            <span aria-hidden="true">←</span>
            Retour à l’accueil
        </a>
        <h1 class="mt-6 text-3xl font-black tracking-tight text-slate-950">Connexion à Smart Delivery</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">Accédez à votre espace logistique intelligent.</p>
    </div>

    <x-auth-session-status class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" class="text-sm font-black text-slate-700" />
            <x-text-input id="email" class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition focus:border-indigo-500 focus:bg-white focus:ring-indigo-500" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 rounded-xl bg-red-50 px-3 py-2 text-sm font-semibold text-red-600" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Mot de passe" class="text-sm font-black text-slate-700" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-black text-indigo-700 transition hover:text-indigo-900" href="{{ route('password.request') }}">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>
            <x-text-input id="password" class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition focus:border-indigo-500 focus:bg-white focus:ring-indigo-500"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 rounded-xl bg-red-50 px-3 py-2 text-sm font-semibold text-red-600" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="text-sm font-semibold text-slate-600">Se souvenir de moi</span>
            </label>
        </div>

        <button type="submit" class="flex w-full items-center justify-center rounded-2xl bg-slate-950 px-5 py-3.5 text-sm font-black text-white shadow-lg shadow-slate-200 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Se connecter
        </button>

        @if (Route::has('register'))
            <p class="text-center text-sm text-slate-600">
                Vous n’avez pas encore de compte ?
                <a href="{{ route('register') }}" class="font-black text-indigo-700 transition hover:text-indigo-900">Créer un compte</a>
            </p>
        @endif
    </form>
</x-guest-layout>
