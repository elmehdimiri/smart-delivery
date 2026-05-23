<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">{{ __('Modifier utilisateur') }}</h2></x-slot>
    <div class="py-10"><div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="bg-white p-6 shadow-sm sm:rounded-lg border border-gray-100 space-y-5">@csrf @method('PUT')
            <div><x-input-label for="name" :value="__('Nom')" /><x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $user->name)" required /><x-input-error :messages="$errors->get('name')" class="mt-2" /></div>
            <div><x-input-label for="email" :value="__('Email')" /><x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required /><x-input-error :messages="$errors->get('email')" class="mt-2" /></div>
            <div><x-input-label for="phone" :value="__('Telephone')" /><x-text-input id="phone" name="phone" class="mt-1 block w-full" :value="old('phone', $user->phone)" /><x-input-error :messages="$errors->get('phone')" class="mt-2" /></div>
            <div><x-input-label for="role" :value="__('Role')" /><select id="role" name="role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">@foreach ($roles as $key => $label)<option value="{{ $key }}" @selected(old('role', $user->role) === $key)>{{ $label }}</option>@endforeach</select><x-input-error :messages="$errors->get('role')" class="mt-2" /></div>
            <div class="flex justify-end gap-3"><a href="{{ route('admin.users.show', $user) }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700">{{ __('Annuler') }}</a><x-primary-button>{{ __('Enregistrer') }}</x-primary-button></div>
        </form>
    </div></div>
</x-app-layout>
