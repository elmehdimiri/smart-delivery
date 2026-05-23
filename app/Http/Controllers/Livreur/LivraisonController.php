<?php

namespace App\Http\Controllers\Livreur;

use App\Http\Controllers\Controller;
use App\Models\DeliveryPosition;
use App\Models\Livraison;
use App\Models\Notification;
use App\Services\DelayPredictionService;
use App\Services\RouteOptimizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LivraisonController extends Controller
{
    public function __construct(
        private readonly RouteOptimizationService $routeOptimization,
        private readonly DelayPredictionService $delayPrediction,
    ) {
    }

    public function index(Request $request): View
    {
        $livreur = $request->user()->livreur;

        $livraisons = Livraison::query()
            ->where('livreur_id', $livreur->id)
            ->with(['entreprise', 'pointCollecte', 'colis.client.user', 'route'])
            ->withCount('colis')
            ->when($request->filled('statut'), fn ($query) => $query->where('statut', $request->statut))
            ->when($request->filled('date_livraison'), fn ($query) => $query->whereDate('date_livraison', $request->date_livraison))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($query) use ($search) {
                    $query->whereHas('entreprise', fn ($query) => $query->where('nom_entreprise', 'like', "%{$search}%"))
                        ->orWhereHas('colis', fn ($query) => $query->where('code_suivi', 'like', "%{$search}%"))
                        ->orWhereHas('colis.client.user', fn ($query) => $query->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('livreur.livraisons.index', [
            'livraisons' => $livraisons,
            'statuts' => $this->statuts(),
        ]);
    }

    public function show(Request $request, Livraison $livraison): View
    {
        $this->ensureAssignedToLivreur($request, $livraison);

        $livraison->load([
            'entreprise.user',
            'pointCollecte',
            'livreur.user',
            'route',
            'colis.client.user',
            'deliveryPositions' => fn ($query) => $query->latest('recorded_at')->limit(1),
        ]);

        return view('livreur.livraisons.show', [
            'livraison' => $livraison,
            'timeline' => $this->timeline($livraison->statut),
            'nextTransition' => $this->nextTransition($livraison->statut),
            'latestPosition' => $livraison->deliveryPositions->first(),
        ]);
    }

    public function updateStatus(Request $request, Livraison $livraison): RedirectResponse
    {
        $this->ensureAssignedToLivreur($request, $livraison);

        $validated = $request->validate([
            'statut' => ['required', Rule::in(['en_collecte', 'en_route', 'livree'])],
        ]);

        $allowedTransitions = [
            'assignee' => 'en_collecte',
            'en_collecte' => 'en_route',
            'en_route' => 'livree',
        ];

        abort_unless(($allowedTransitions[$livraison->statut] ?? null) === $validated['statut'], 422);

        DB::transaction(function () use ($livraison, $validated) {
            $livraison->update(['statut' => $validated['statut']]);

            $colisStatus = [
                'en_collecte' => 'collecte',
                'en_route' => 'en_route',
                'livree' => 'livre',
            ][$validated['statut']];

            $livraison->colis()->update(['statut' => $colisStatus]);

            if (in_array($validated['statut'], ['en_route', 'livree'], true)) {
                $this->notifyClientsForStatus($livraison->fresh('colis.client.user'), $validated['statut']);
            }

            $this->delayPrediction->updateLivraison($livraison->fresh(['colis', 'deliveryPositions']));
        });

        return redirect()
            ->route('livreur.livraisons.show', $livraison)
            ->with('success', 'Statut mis a jour avec succes.');
    }

    public function updatePosition(Request $request, Livraison $livraison): RedirectResponse
    {
        $this->ensureAssignedToLivreur($request, $livraison);

        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        DB::transaction(function () use ($request, $livraison, $validated) {
            $position = DeliveryPosition::create([
                'livraison_id' => $livraison->id,
                'livreur_id' => $request->user()->livreur->id,
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'recorded_at' => now(),
            ]);

            $request->user()->livreur->update([
                'position_lat' => $validated['latitude'],
                'position_lng' => $validated['longitude'],
            ]);

            // ETA is recalculated from the latest GPS point using the local Haversine route estimate.
            // This keeps the academic demo fully free with Leaflet/OpenStreetMap.
            $routeData = $this->routeOptimization->calculateRoute($livraison->fresh(['pointCollecte', 'livreur']), $position);
            $updatedLivraison = $this->routeOptimization->persistRoute($livraison, $routeData);
            $this->delayPrediction->updateLivraison($updatedLivraison);
        });

        return redirect()
            ->route('livreur.livraisons.show', $livraison)
            ->with('success', 'Position GPS mise a jour.');
    }

    public function latestPosition(Request $request, Livraison $livraison): JsonResponse
    {
        $this->ensureAssignedToLivreur($request, $livraison);

        $position = $livraison->deliveryPositions()
            ->where('livreur_id', $request->user()->livreur->id)
            ->latest('recorded_at')
            ->first();

        if (! $position) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune position disponible',
            ]);
        }

        return response()->json([
            'success' => true,
            'livraison_id' => $livraison->id,
            'livreur' => [
                'id' => $request->user()->livreur->id,
                'name' => $request->user()->name,
            ],
            'position' => [
                'latitude' => $position->latitude,
                'longitude' => $position->longitude,
                'recorded_at' => $position->recorded_at?->toDateTimeString(),
            ],
            'status' => $livraison->fresh()->statut,
            'eta' => $livraison->fresh()->eta?->toDateTimeString(),
            'temps_restant' => $livraison->fresh()->temps_restant,
            'distance_restante' => $livraison->fresh()->distance_restante,
            'retard_predit' => (bool) $livraison->fresh()->retard_predit,
            'delay_risk_level' => $livraison->fresh()->delay_risk_level,
        ]);
    }

    private function ensureAssignedToLivreur(Request $request, Livraison $livraison): void
    {
        abort_unless($livraison->livreur_id === $request->user()->livreur?->id, 403);
    }

    private function notifyClientsForStatus(Livraison $livraison, string $status): void
    {
        $message = $status === 'en_route'
            ? 'Votre colis est en route.'
            : 'Votre colis a ete livre avec succes.';

        $livraison->colis
            ->pluck('client.user_id')
            ->filter()
            ->unique()
            ->each(fn ($userId) => Notification::create([
                'user_id' => $userId,
                'livraison_id' => $livraison->id,
                'message' => $message,
                'date_envoi' => now(),
            ]));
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
        $steps = ['assignee', 'en_collecte', 'en_route', 'livree'];
        $currentIndex = array_search($currentStatus, $steps, true);

        return collect($steps)
            ->map(fn ($status, $index) => [
                'label' => $this->statuts()[$status],
                'active' => $currentIndex !== false && $index <= $currentIndex,
            ])
            ->all();
    }

    private function nextTransition(string $status): ?array
    {
        return [
            'assignee' => ['status' => 'en_collecte', 'label' => 'Demarrer collecte'],
            'en_collecte' => ['status' => 'en_route', 'label' => 'Marquer en route'],
            'en_route' => ['status' => 'livree', 'label' => 'Terminer la livraison'],
        ][$status] ?? null;
    }
}
