<?php

namespace App\Http\Controllers;

use App\Models\Colis;
use App\Services\DelayPredictionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function __construct(private readonly DelayPredictionService $delayPrediction)
    {
    }

    public function form(): View
    {
        return view('tracking.form');
    }

    public function show(Request $request, ?string $code_suivi = null): View|RedirectResponse
    {
        $code = $code_suivi ?? $request->string('code_suivi')->toString();

        $colis = Colis::query()
            ->where('code_suivi', $code)
            ->with([
                'client.user',
                'livraison.entreprise',
                'livraison.pointCollecte',
                'livraison.livreur.user',
                'livraison.route',
                'livraison.deliveryPositions' => fn ($query) => $query->latest('recorded_at')->limit(1),
            ])
            ->first();

        if (! $colis) {
            return back()
                ->withInput()
                ->withErrors(['code_suivi' => 'Code de suivi introuvable.']);
        }

        $livraison = $this->delayPrediction->updateLivraison($colis->livraison);

        return view('tracking.show', [
            'colis' => $colis,
            'livraison' => $livraison->load(['entreprise', 'pointCollecte', 'livreur.user', 'route', 'deliveryPositions']),
            'latestPosition' => $colis->livraison->deliveryPositions->first(),
        ]);
    }

    public function latest(string $code_suivi): JsonResponse
    {
        $colis = Colis::query()
            ->where('code_suivi', $code_suivi)
            ->with([
                'livraison.entreprise',
                'livraison.pointCollecte',
                'livraison.livreur.user',
                'livraison.route',
            ])
            ->firstOrFail();

        $livraison = $this->delayPrediction->updateLivraison($colis->livraison);
        $position = $livraison->deliveryPositions()->latest('recorded_at')->first();

        return response()->json([
            'success' => true,
            'code_suivi' => $colis->code_suivi,
            'colis_status' => $colis->fresh()->statut,
            'livraison_status' => $livraison->statut,
            'eta' => $livraison->eta?->toDateTimeString(),
            'temps_restant' => $livraison->temps_restant,
            'distance_restante' => $livraison->distance_restante,
            'retard_predit' => (bool) $livraison->retard_predit,
            'delay_risk_level' => $livraison->delay_risk_level,
            'position' => $position ? [
                'latitude' => $position->latitude,
                'longitude' => $position->longitude,
                'recorded_at' => $position->recorded_at?->toDateTimeString(),
            ] : null,
        ]);
    }
}
