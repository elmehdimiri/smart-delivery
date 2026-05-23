<x-guest-layout>
    <div class="mb-8">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 transition hover:text-indigo-700">
            <span aria-hidden="true">←</span>
            Retour à l’accueil
        </a>
        <h1 class="mt-6 text-3xl font-black tracking-tight text-slate-950">Vérification de l’email</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">
            Avant de continuer, vérifiez votre adresse email via le lien que nous venons de vous envoyer. Vous pouvez demander un nouvel envoi si nécessaire.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
            Un nouveau lien de vérification a été envoyé à l’adresse utilisée lors de l’inscription.
        </div>
    @endif

    <div class="space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit" class="flex w-full items-center justify-center rounded-2xl bg-slate-950 px-5 py-3.5 text-sm font-black text-white shadow-lg shadow-slate-200 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Renvoyer l’email de vérification
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="flex w-full items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3.5 text-sm font-black text-slate-700 transition hover:-translate-y-0.5 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Se déconnecter
            </button>
        </form>
    </div>
</x-guest-layout>
