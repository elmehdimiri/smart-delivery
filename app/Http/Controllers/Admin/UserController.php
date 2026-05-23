<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->with(['entreprise', 'livreur', 'client'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(fn ($query) => $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%"));
            })
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->role))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', ['users' => $users, 'roles' => $this->roles()]);
    }

    public function show(User $user): View
    {
        $user->load(['entreprise.livraisons', 'livreur.livraisons', 'client.colis.livraison']);

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', ['user' => $user, 'roles' => $this->roles()]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in(array_keys($this->roles()))],
        ]);

        DB::transaction(function () use ($user, $validated) {
            $user->update($validated);
            $this->ensureProfileForRole($user->fresh());
        });

        return redirect()->route('admin.users.show', $user)->with('success', 'Utilisateur mis a jour avec succes.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 403, 'Un administrateur ne peut pas supprimer son propre compte.');

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprime avec succes.');
    }

    private function ensureProfileForRole(User $user): void
    {
        match ($user->role) {
            'entreprise' => $user->entreprise()->firstOrCreate([], [
                'nom_entreprise' => $user->name,
                'adresse' => 'A definir',
                'ville' => 'A definir',
            ]),
            'livreur' => $user->livreur()->firstOrCreate([], [
                'vehicule' => null,
                'statut' => 'disponible',
            ]),
            'client' => $user->client()->firstOrCreate([], [
                'adresse' => null,
                'ville' => null,
            ]),
            default => null,
        };
    }

    private function roles(): array
    {
        return [
            'admin' => 'Admin',
            'entreprise' => 'Entreprise',
            'livreur' => 'Livreur',
            'client' => 'Client',
        ];
    }
}
