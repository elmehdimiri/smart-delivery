<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Livraison;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LivraisonController extends Controller
{
    public function index(Request $request): View
    {
        $client = $request->user()->client()->firstOrCreate();
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $livraisons = Livraison::query()
            ->whereHas('colis', fn ($query) => $query->where('client_id', $client->id))
            ->with([
                'entreprise',
                'pointCollecte',
                'livreur.user',
                'route',
                'deliveryPositions' => fn ($query) => $query->latest('recorded_at')->limit(1),
                'colis' => fn ($query) => $query->where('client_id', $client->id),
            ])
            ->when($search, fn ($query) => $query->whereHas('colis', fn ($colis) => $colis
                ->where('client_id', $client->id)
                ->where('code_suivi', 'like', "%{$search}%")))
            ->when($status, fn ($query) => $query->where(function ($nested) use ($status, $client) {
                $nested->where('statut', $status)
                    ->orWhereHas('colis', fn ($colis) => $colis->where('client_id', $client->id)->where('statut', $status));
            }))
            ->latest('date_livraison')
            ->paginate(8)
            ->withQueryString();

        return view('client.livraisons.index', [
            'livraisons' => $livraisons,
            'statusOptions' => [
                'en_attente' => 'En attente',
                'assignee' => 'Assignée',
                'en_collecte' => 'En collecte',
                'en_route' => 'En route',
                'livree' => 'Livrée',
                'annulee' => 'Annulée',
                'collecte' => 'Collecté',
                'livre' => 'Livré',
            ],
        ]);
    }

    public function show(Request $request, Livraison $livraison): View
    {
        $client = $request->user()->client()->firstOrCreate();
        $this->authorizeClientLivraison($livraison, $client->id);

        $livraison->load([
            'entreprise',
            'pointCollecte',
            'livreur.user',
            'route',
            'deliveryPositions' => fn ($query) => $query->latest('recorded_at')->limit(1),
            'colis' => fn ($query) => $query->where('client_id', $client->id)->with('client.user'),
        ]);

        return view('client.livraisons.show', [
            'livraison' => $livraison,
            'latestPosition' => $livraison->deliveryPositions->first(),
            'primaryColis' => $livraison->colis->first(),
        ]);
    }

    private function authorizeClientLivraison(Livraison $livraison, int $clientId): void
    {
        abort_unless(
            $livraison->colis()->where('client_id', $clientId)->exists(),
            403
        );
    }
}
