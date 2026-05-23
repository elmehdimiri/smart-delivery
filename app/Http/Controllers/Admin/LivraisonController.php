<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livraison;
use App\Models\Livreur;
use App\Services\DelayPredictionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LivraisonController extends Controller
{
    public function index(Request $request): View
    {
        $livraisons = Livraison::query()
            ->with(['entreprise.user', 'livreur.user', 'pointCollecte', 'route'])
            ->withCount('colis')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(fn ($query) => $query
                    ->whereHas('entreprise', fn ($query) => $query->where('nom_entreprise', 'like', "%{$search}%"))
                    ->orWhereHas('colis', fn ($query) => $query->where('code_suivi', 'like', "%{$search}%"))
                    ->orWhereHas('colis.client.user', fn ($query) => $query->where('name', 'like', "%{$search}%")));
            })
            ->when($request->filled('statut'), fn ($query) => $query->where('statut', $request->statut))
            ->when($request->filled('livreur_id'), fn ($query) => $query->where('livreur_id', $request->livreur_id))
            ->when($request->filled('date_livraison'), fn ($query) => $query->whereDate('date_livraison', $request->date_livraison))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.livraisons.index', [
            'livraisons' => $livraisons,
            'livreurs' => Livreur::with('user')->orderBy('id')->get(),
            'statuts' => $this->statuts(),
        ]);
    }

    public function show(Livraison $livraison): View
    {
        $livraison->load([
            'entreprise.user',
            'livreur.user',
            'pointCollecte',
            'colis.client.user',
            'route',
            'notifications.user',
            'deliveryPositions' => fn ($query) => $query->latest('recorded_at')->limit(1),
        ]);

        $livraison = app(DelayPredictionService::class)->updateLivraison($livraison)->load([
            'entreprise.user',
            'livreur.user',
            'pointCollecte',
            'colis.client.user',
            'route',
            'notifications.user',
            'deliveryPositions' => fn ($query) => $query->latest('recorded_at')->limit(1),
        ]);

        return view('admin.livraisons.show', [
            'livraison' => $livraison,
            'latestPosition' => $livraison->deliveryPositions->first(),
            'statuts' => $this->statuts(),
        ]);
    }

    public function updateStatus(Request $request, Livraison $livraison): RedirectResponse
    {
        $validated = $request->validate([
            'statut' => ['required', Rule::in(array_keys($this->statuts()))],
        ]);

        $livraison->update($validated);

        return redirect()->route('admin.livraisons.show', $livraison)->with('success', 'Statut de livraison mis a jour.');
    }

    private function statuts(): array
    {
        return [
            'en_attente' => 'En attente',
            'assignee' => 'Assignee',
            'en_collecte' => 'En collecte',
            'en_route' => 'En route',
            'livree' => 'Livree',
            'annulee' => 'Annulee',
        ];
    }
}
