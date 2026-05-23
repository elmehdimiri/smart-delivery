<?php

namespace App\Services;

use App\Models\Livraison;
use Illuminate\Support\Carbon;

class DelayPredictionService
{
    public function predict(Livraison $livraison): array
    {
        $livraison->loadMissing(['colis', 'deliveryPositions']);

        $riskScore = 0;
        $estimatedMinutes = (int) ($livraison->temps_estime ?? $livraison->route?->temps_total ?? 0);
        $distance = (float) ($livraison->distance_restante ?? $livraison->distance ?? $livraison->route?->distance_totale ?? 0);
        $startedAt = $livraison->updated_at ?? $livraison->created_at;
        $elapsedMinutes = $startedAt ? $startedAt->diffInMinutes(now()) : 0;
        $lastGps = $livraison->deliveryPositions()->latest('recorded_at')->first();

        // Academic rule engine: combine elapsed time, inactivity, route size, and operational complexity.
        if ($estimatedMinutes > 0 && $elapsedMinutes > $estimatedMinutes) {
            $riskScore += 3;
        }

        if ($lastGps && $lastGps->recorded_at?->lt(now()->subMinutes(20))) {
            $riskScore += 2;
        } elseif (! $lastGps && in_array($livraison->statut, ['en_collecte', 'en_route'], true)) {
            $riskScore += 2;
        }

        if ($livraison->colis->count() >= 5) {
            $riskScore += 1;
        }

        if ($distance >= 25) {
            $riskScore += 1;
        }

        if ($livraison->date_livraison && $livraison->date_livraison->isPast() && ! in_array($livraison->statut, ['livree', 'annulee'], true)) {
            $riskScore += 2;
        }

        $level = match (true) {
            $riskScore >= 3 => 'eleve',
            $riskScore >= 2 => 'moyen',
            default => 'faible',
        };

        return [
            'retard_predit' => $level !== 'faible',
            'risk_level' => $level,
            'score' => $riskScore,
            'evaluated_at' => Carbon::now(),
        ];
    }

    public function updateLivraison(Livraison $livraison): Livraison
    {
        $prediction = $this->predict($livraison);

        $livraison->update([
            'retard_predit' => $prediction['retard_predit'],
            'delay_risk_level' => $prediction['risk_level'],
        ]);

        return $livraison->fresh();
    }
}
