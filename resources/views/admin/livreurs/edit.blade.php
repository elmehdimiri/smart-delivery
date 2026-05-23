<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">{{ __('Modifier livreur') }}</h2></x-slot>
<div class="py-10"><div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8"><form method="POST" action="{{ route('admin.livreurs.update',$livreur) }}" class="bg-white p-6 shadow-sm sm:rounded-lg border border-gray-100 space-y-5">@csrf @method('PUT')
<div><x-input-label for="vehicule" :value="__('Vehicule')" /><x-text-input id="vehicule" name="vehicule" class="mt-1 block w-full" :value="old('vehicule',$livreur->vehicule)" /></div>
<div><x-input-label for="statut" :value="__('Statut')" /><select id="statut" name="statut" class="mt-1 block w-full rounded-md border-gray-300">@foreach($statuts as $key=>$label)<option value="{{ $key }}" @selected(old('statut',$livreur->statut)===$key)>{{ $label }}</option>@endforeach</select></div>
<div class="flex justify-end gap-3"><a href="{{ route('admin.livreurs.show',$livreur) }}" class="rounded-md border px-4 py-2 text-sm font-semibold">{{ __('Annuler') }}</a><x-primary-button>{{ __('Enregistrer') }}</x-primary-button></div>
</form></div></div></x-app-layout>
