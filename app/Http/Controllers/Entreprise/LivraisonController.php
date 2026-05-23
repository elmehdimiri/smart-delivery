<?php

namespace App\Http\Controllers\Entreprise;

use App\Http\Controllers\Controller;
use App\Http\Requests\Entreprise\StoreLivraisonRequest;
use App\Http\Requests\Entreprise\UpdateLivraisonRequest;
use App\Models\Client;
use App\Models\Livraison;
use App\Models\Livreur;
use App\Models\Notification;
use App\Models\PointCollecte;
use App\Services\DelayPredictionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LivraisonController extends Controller
{
    public function index(Request $request): View
    {
        $entreprise = $request->user()->entreprise;

        $livraisons = Livraison::query()
            ->where('entreprise_id', $entreprise->id)
            ->with(['pointCollecte', 'livreur.user'])
            ->withCount('colis')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($query) use ($search) {
                    $query->where('id', $search)
                        ->orWhereHas('colis', fn ($query) => $query->where('code_suivi', 'like', "%{$search}%"))
                        ->orWhereHas('colis.client.user', fn ($query) => $query->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($request->filled('statut'), fn ($query) => $query->where('statut', $request->statut))
            ->when($request->filled('date_livraison'), fn ($query) => $query->whereDate('date_livraison', $request->date_livraison))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('entreprise.livraisons.index', [
            'livraisons' => $livraisons,
            'statuts' => $this->statuts(),
        ]);
    }

    public function create(): View
    {
        return view('entreprise.livraisons.create', $this->formData());
    }

    public function store(StoreLivraisonRequest $request): RedirectResponse
    {
        $livraison = DB::transaction(function () use ($request) {
            $data = $request->validated();
            $entreprise = $request->user()->entreprise;

            $livraison = Livraison::create([
                'entreprise_id' => $entreprise->id,
                'point_collecte_id' => $data['point_collecte_id'],
                'date_livraison' => $data['date_livraison'] ?? null,
                'livreur_id' => $data['livreur_id'] ?? null,
                'statut' => filled($data['livreur_id'] ?? null) ? 'assignee' : 'en_attente',
                'distance' => $data['distance'] ?? null,
                'temps_estime' => $data['temps_estime'] ?? null,
            ]);

            foreach ($data['colis'] as $colisData) {
                $colis = $livraison->colis()->create([
                    'client_id' => $colisData['client_id'],
                    'poids' => $colisData['poids'] ?? null,
                    'type' => $colisData['type'] ?? null,
                    'description' => $colisData['description'] ?? null,
                    'code_suivi' => $this->generateTrackingCode(),
                    'statut' => 'en_attente',
                ]);

                Notification::create([
                    'user_id' => $colis->client->user_id,
                    'livraison_id' => $livraison->id,
                    'message' => "Votre colis {$colis->code_suivi} a ete enregistre.",
                    'date_envoi' => now(),
                ]);
            }

            $livraison->route()->create([
                'distance_totale' => null,
                'temps_total' => null,
                'itineraire' => null,
            ]);

            if ($livraison->livreur?->user_id) {
                Notification::create([
                    'user_id' => $livraison->livreur->user_id,
                    'livraison_id' => $livraison->id,
                    'message' => "Une nouvelle livraison #{$livraison->id} vous a ete assignee.",
                    'date_envoi' => now(),
                ]);
            }

            return $livraison;
        });

        return redirect()
            ->route('entreprise.livraisons.show', $livraison)
            ->with('success', 'Livraison creee avec succes.');
    }

    public function show(Request $request, Livraison $livraison): View
    {
        $this->ensureOwnsLivraison($request, $livraison);

        $livraison->load([
            'entreprise.user',
            'pointCollecte',
            'livreur.user',
            'route',
            'colis.client.user',
            'deliveryPositions' => fn ($query) => $query->latest('recorded_at')->limit(1),
        ]);

        $livraison = app(DelayPredictionService::class)->updateLivraison($livraison)->load([
            'entreprise.user',
            'pointCollecte',
            'livreur.user',
            'route',
            'colis.client.user',
            'deliveryPositions' => fn ($query) => $query->latest('recorded_at')->limit(1),
        ]);

        return view('entreprise.livraisons.show', [
            'livraison' => $livraison,
            'timeline' => $this->timeline($livraison->statut),
            'latestPosition' => $livraison->deliveryPositions->first(),
        ]);
    }

    public function edit(Request $request, Livraison $livraison): View
    {
        $this->ensureOwnsLivraison($request, $livraison);

        $livraison->load('colis.client.user');

        return view('entreprise.livraisons.edit', array_merge(
            ['livraison' => $livraison, 'statuts' => $this->statuts()],
            $this->formData()
        ));
    }

    public function update(UpdateLivraisonRequest $request, Livraison $livraison): RedirectResponse
    {
        DB::transaction(function () use ($request, $livraison) {
            $data = $request->validated();

            $livraison->update([
                'point_collecte_id' => $data['point_collecte_id'],
                'date_livraison' => $data['date_livraison'] ?? null,
                'livreur_id' => $data['livreur_id'] ?? null,
                'statut' => $data['statut'],
                'distance' => $data['distance'] ?? null,
                'temps_estime' => $data['temps_estime'] ?? null,
                'eta' => $data['eta'] ?? null,
                'retard_predit' => $request->boolean('retard_predit'),
            ]);

            foreach ($data['colis'] ?? [] as $colisData) {
                $colis = $livraison->colis()->whereKey($colisData['id'])->firstOrFail();

                $colis->update([
                    'client_id' => $colisData['client_id'],
                    'poids' => $colisData['poids'] ?? null,
                    'type' => $colisData['type'] ?? null,
                    'description' => $colisData['description'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('entreprise.livraisons.show', $livraison)
            ->with('success', 'Livraison mise a jour avec succes.');
    }

    public function destroy(Request $request, Livraison $livraison): RedirectResponse
    {
        $this->ensureOwnsLivraison($request, $livraison);

        $livraison->delete();

        return redirect()
            ->route('entreprise.livraisons.index')
            ->with('success', 'Livraison supprimee avec succes.');
    }

    private function ensureOwnsLivraison(Request $request, Livraison $livraison): void
    {
        abort_unless($livraison->entreprise_id === $request->user()->entreprise?->id, 403);
    }

    private function formData(): array
    {
        return [
            'pointsCollecte' => PointCollecte::orderBy('ville')->orderBy('nom')->get(),
            'livreurs' => Livreur::with('user')->orderBy('statut')->get(),
            'clients' => Client::with('user')->orderBy('id')->get(),
        ];
    }

    private function generateTrackingCode(): string
    {
        do {
            $code = 'SD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (\App\Models\Colis::where('code_suivi', $code)->exists());

        return $code;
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

    private function timeline(string $currentStatus): array
    {
        $steps = ['en_attente', 'assignee', 'en_collecte', 'en_route', 'livree'];
        $currentIndex = array_search($currentStatus, $steps, true);

        return collect($steps)
            ->map(fn ($status, $index) => [
                'label' => $this->statuts()[$status],
                'active' => $currentIndex !== false && $index <= $currentIndex,
            ])
            ->all();
    }
}
