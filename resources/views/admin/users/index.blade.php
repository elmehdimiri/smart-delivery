<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Utilisateurs" subtitle="Gestion des comptes et des roles" badge="Administration" />
    </x-slot>
    <div class="py-10"><div class="sd-shell space-y-6">
        @if (session('success'))<div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>@endif
        <form method="GET" class="sd-filter">
            <div class="grid gap-4 md:grid-cols-3">
                <x-text-input name="search" class="sd-input block w-full" :value="request('search')" placeholder="Nom, email ou telephone" />
                <select name="role" class="sd-input block w-full">
                    <option value="">{{ __('Tous les roles') }}</option>
                    @foreach ($roles as $key => $label)<option value="{{ $key }}" @selected(request('role') === $key)>{{ $label }}</option>@endforeach
                </select>
                <div class="flex gap-2"><button class="sd-btn-primary">{{ __('Filtrer') }}</button><a href="{{ route('admin.users.index') }}" class="sd-btn-secondary">{{ __('Reset') }}</a></div>
            </div>
        </form>
        <div class="sd-table-wrap"><div class="overflow-x-auto">
            <table class="sd-table"><thead><tr>
                @foreach (['Nom','Email','Telephone','Role','Actions'] as $heading)<th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">{{ __($heading) }}</th>@endforeach
            </tr></thead><tbody class="divide-y divide-gray-100">
                @forelse ($users as $user)<tr>
                    <td class="px-4 py-4 text-sm font-semibold text-gray-900">{{ $user->name }}</td>
                    <td class="px-4 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                    <td class="px-4 py-4 text-sm text-gray-600">{{ $user->phone ?? '-' }}</td>
                    <td class="px-4 py-4 text-sm text-gray-600"><x-status-badge :status="$user->role" /></td>
                    <td class="px-4 py-4 text-sm"><div class="flex gap-3">
                        <a class="font-medium text-indigo-600" href="{{ route('admin.users.show', $user) }}">{{ __('Voir') }}</a>
                        <a class="font-medium text-gray-700" href="{{ route('admin.users.edit', $user) }}">{{ __('Modifier') }}</a>
                        @if (! auth()->user()->is($user))
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Supprimer cet utilisateur ?')">@csrf @method('DELETE')<button class="font-medium text-red-600">{{ __('Supprimer') }}</button></form>
                        @endif
                    </div></td>
                </tr>@empty<tr><td colspan="5" class="px-4 py-12"><x-empty-state title="Aucun utilisateur trouve" message="Essayez de modifier les filtres de recherche." icon="U" /></td></tr>@endforelse
            </tbody></table>
        </div><div class="border-t px-4 py-3">{{ $users->links() }}</div></div>
    </div></div>
</x-app-layout>
