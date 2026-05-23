<x-app-layout>
    <x-slot name="header"><div class="flex justify-between gap-3"><h2 class="font-semibold text-xl text-gray-800">{{ __('Profil utilisateur') }}</h2><a href="{{ route('admin.users.edit', $user) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">{{ __('Modifier') }}</a></div></x-slot>
    <div class="py-10"><div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @if (session('success'))<div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>@endif
        <div class="bg-white p-6 shadow-sm sm:rounded-lg border border-gray-100">
            <dl class="grid gap-5 sm:grid-cols-2">
                <div><dt class="text-sm text-gray-500">{{ __('Nom') }}</dt><dd class="font-medium text-gray-900">{{ $user->name }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Email') }}</dt><dd class="font-medium text-gray-900">{{ $user->email }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Telephone') }}</dt><dd class="font-medium text-gray-900">{{ $user->phone ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Role') }}</dt><dd class="font-medium text-gray-900">{{ $user->role }}</dd></div>
            </dl>
        </div>
        <div class="bg-white p-6 shadow-sm sm:rounded-lg border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-900">{{ __('Profil lie') }}</h3>
            <p class="mt-3 text-sm text-gray-600">
                @if ($user->entreprise) {{ __('Entreprise') }}: {{ $user->entreprise->nom_entreprise }}
                @elseif ($user->livreur) {{ __('Livreur') }}: {{ $user->livreur->vehicule ?? 'Vehicule non defini' }}
                @elseif ($user->client) {{ __('Client') }}: {{ $user->client->ville ?? 'Ville non definie' }}
                @else {{ __('Aucun profil lie.') }} @endif
            </p>
        </div>
    </div></div>
</x-app-layout>
