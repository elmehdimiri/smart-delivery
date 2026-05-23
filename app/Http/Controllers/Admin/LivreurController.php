<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livreur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LivreurController extends Controller
{
    public function index(Request $request): View
    {
        $livreurs = Livreur::query()
            ->with('user')
            ->withCount('livraisons')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(fn ($query) => $query
                    ->where('vehicule', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($query) => $query
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")));
            })
            ->when($request->filled('statut'), fn ($query) => $query->where('statut', $request->statut))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.livreurs.index', ['livreurs' => $livreurs, 'statuts' => $this->statuts()]);
    }

    public function show(Livreur $livreur): View
    {
        $livreur->load([
            'user',
            'livraisons.entreprise',
            'livraisons.pointCollecte',
            'deliveryPositions' => fn ($query) => $query->latest('recorded_at')->limit(1),
        ]);

        return view('admin.livreurs.show', [
            'livreur' => $livreur,
            'latestPosition' => $livreur->deliveryPositions->first(),
        ]);
    }

    public function edit(Livreur $livreur): View
    {
        return view('admin.livreurs.edit', ['livreur' => $livreur, 'statuts' => $this->statuts()]);
    }

    public function update(Request $request, Livreur $livreur): RedirectResponse
    {
        $validated = $request->validate([
            'vehicule' => ['nullable', 'string', 'max:255'],
            'statut' => ['required', Rule::in(array_keys($this->statuts()))],
        ]);

        $livreur->update($validated);

        return redirect()->route('admin.livreurs.show', $livreur)->with('success', 'Livreur mis a jour avec succes.');
    }

    private function statuts(): array
    {
        return [
            'disponible' => 'Disponible',
            'occupe' => 'Occupe',
            'inactif' => 'Inactif',
        ];
    }
}
