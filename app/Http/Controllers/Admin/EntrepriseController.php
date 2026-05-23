<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entreprise;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EntrepriseController extends Controller
{
    public function index(Request $request): View
    {
        $entreprises = Entreprise::query()
            ->with('user')
            ->withCount('livraisons')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(fn ($query) => $query
                    ->where('nom_entreprise', 'like', "%{$search}%")
                    ->orWhere('ville', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($query) => $query
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.entreprises.index', compact('entreprises'));
    }

    public function show(Entreprise $entreprise): View
    {
        $entreprise->load(['user', 'livraisons.livreur.user', 'livraisons.pointCollecte']);

        return view('admin.entreprises.show', compact('entreprise'));
    }

    public function edit(Entreprise $entreprise): View
    {
        return view('admin.entreprises.edit', compact('entreprise'));
    }

    public function update(Request $request, Entreprise $entreprise): RedirectResponse
    {
        $validated = $request->validate([
            'nom_entreprise' => ['required', 'string', 'max:255'],
            'adresse' => ['required', 'string', 'max:255'],
            'ville' => ['required', 'string', 'max:255'],
        ]);

        $entreprise->update($validated);

        return redirect()->route('admin.entreprises.show', $entreprise)->with('success', 'Entreprise mise a jour avec succes.');
    }
}
