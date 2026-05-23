<x-guest-layout>
    <div class="mb-8">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 transition hover:text-indigo-700">
            <span aria-hidden="true">←</span>
            Retour à l’accueil
        </a>
        <h1 class="mt-6 text-3xl font-black tracking-tight text-slate-950">Nouveau mot de passe</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">Sécurisez votre accès Smart Delivery avec un nouveau mot de passe.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" value="Email" class="text-sm font-black text-slate-700" />
            <x-text-input id="email" class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition focus:border-indigo-500 focus:bg-white focus:ring-indigo-500" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 rounded-xl bg-red-50 px-3 py-2 text-sm font-semibold text-red-600" />
        </div>

        <div>
            <x-input-label for="password" value="Mot de passe" class="text-sm font-black text-slate-700" />
            <x-text-input id="password" class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition focus:border-indigo-500 focus:bg-white focus:ring-indigo-500" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 rounded-xl bg-red-50 px-3 py-2 text-sm font-semibold text-red-600" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Confirmation du mot de passe" class="text-sm font-black text-slate-700" />
            <x-text-input id="password_confirmation" class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition focus:border-indigo-500 focus:bg-white focus:ring-indigo-500"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 rounded-xl bg-red-50 px-3 py-2 text-sm font-semibold text-red-600" />
        </div>

        <button type="submit" class="flex w-full items-center justify-center rounded-2xl bg-slate-950 px-5 py-3.5 text-sm font-black text-white shadow-lg shadow-slate-200 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Réinitialiser le mot de passe
        </button>
    </form>
</x-guest-layout>
