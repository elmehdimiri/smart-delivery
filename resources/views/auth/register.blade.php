<x-guest-layout>
    <div class="mb-8">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 transition hover:text-indigo-700">
            <span aria-hidden="true">←</span>
            Retour à l’accueil
        </a>
        <h1 class="mt-6 text-3xl font-black tracking-tight text-slate-950">Créer un compte Smart Delivery</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">Rejoignez la plateforme intelligente de gestion des livraisons.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" value="Nom complet" class="text-sm font-black text-slate-700" />
            <x-text-input id="name" class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition focus:border-indigo-500 focus:bg-white focus:ring-indigo-500" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 rounded-xl bg-red-50 px-3 py-2 text-sm font-semibold text-red-600" />
        </div>

        <div>
            <x-input-label for="email" value="Email" class="text-sm font-black text-slate-700" />
            <x-text-input id="email" class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition focus:border-indigo-500 focus:bg-white focus:ring-indigo-500" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 rounded-xl bg-red-50 px-3 py-2 text-sm font-semibold text-red-600" />
        </div>

        <div>
            <x-input-label for="phone" value="Téléphone" class="text-sm font-black text-slate-700" />
            <x-text-input id="phone" class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition focus:border-indigo-500 focus:bg-white focus:ring-indigo-500" type="tel" name="phone" :value="old('phone')" autocomplete="tel" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2 rounded-xl bg-red-50 px-3 py-2 text-sm font-semibold text-red-600" />
        </div>

        <div>
            <x-input-label for="role" value="Type de compte" class="text-sm font-black text-slate-700" />
            <div class="mt-2 grid gap-3 sm:grid-cols-3">
                @foreach ([
                    'entreprise' => ['Entreprise', 'Créer et suivre les livraisons'],
                    'livreur' => ['Livreur', 'Gérer les tournées assignées'],
                    'client' => ['Client', 'Suivre les colis en ligne'],
                ] as $value => [$label, $description])
                    <label class="group cursor-pointer">
                        <input type="radio" name="role" value="{{ $value }}" class="peer sr-only" @checked(old('role', 'client') === $value) required>
                        <span class="block h-full rounded-2xl border border-slate-200 bg-slate-50 p-3 transition peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:ring-2 peer-checked:ring-indigo-100 group-hover:border-indigo-200">
                            <span class="block text-sm font-black text-slate-950">{{ $label }}</span>
                            <span class="mt-1 block text-xs leading-5 text-slate-500">{{ $description }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2 rounded-xl bg-red-50 px-3 py-2 text-sm font-semibold text-red-600" />
        </div>

        <div>
            <x-input-label for="password" value="Mot de passe" class="text-sm font-black text-slate-700" />
            <x-text-input id="password" class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm transition focus:border-indigo-500 focus:bg-white focus:ring-indigo-500"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />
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
            Créer mon compte
        </button>

        <p class="text-center text-sm text-slate-600">
            Déjà inscrit ?
            <a href="{{ route('login') }}" class="font-black text-indigo-700 transition hover:text-indigo-900">Se connecter</a>
        </p>
    </form>
</x-guest-layout>
