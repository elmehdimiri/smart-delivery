<?php

namespace App\Services;

use App\Models\DeliveryPosition;
use App\Models\Livraison;
use Illuminate\Support\Carbon;

class RouteOptimizationService
{
    private const AVERAGE_CITY_SPEED_KMH = 35;

    public function calculateRoute(Livraison $livraison, ?DeliveryPosition $latestPosition = null): array
    {
        $livraison->loadMissing(['pointCollecte', 'route', 'colis', 'livreur']);

        $origin = $this->originCoordinates($livraison, $latestPosition);
        $destination = $this->pointCoordinates($livraison);

        if (! $origin || ! $destination) {
            return $this->emptyResult();
        }

        return $this->fallbackRoute($origin, $destination, $livraison);
    }

    public function estimateEta(int $durationMinutes, ?Carbon $from = null): ?Carbon
    {
        if ($durationMinutes <= 0) {
            return null;
        }

        return ($from ?? now())->copy()->addMinutes($durationMinutes);
    }

    public function formatDirections(array $directions): array
    {
        $coordinates = $directions['coordinates'] ?? $directions['path'] ?? [];
        $distance = (float) ($directions['distance_km'] ?? 0);
        $duration = (int) ($directions['duration_minutes'] ?? 0);

        return [
            'distance_km' => round($distance, 2),
            'duration_minutes' => $duration,
            'eta' => $this->estimateEta($duration)?->toDateTimeString(),
            'coordinates' => collect($coordinates)
                ->filter(fn ($point) => filled($point['lat']) && filled($point['lng']))
                ->values()
                ->all(),
            'path' => collect($coordinates)
                ->filter(fn ($point) => filled($point['lat']) && filled($point['lng']))
                ->values()
                ->all(),
            'provider' => 'leaflet_fallback',
            'raw_summary' => $directions['raw_summary'] ?? 'Estimation Haversine locale',
        ];
    }

    public function persistRoute(Livraison $livraison, array $routeData): Livraison
    {
        $eta = $this->estimateEta($routeData['duration_minutes'] ?? 0);

        $livraison->route()->updateOrCreate(
            ['livraison_id' => $livraison->id],
            [
                'distance_totale' => $routeData['distance_km'] ?? null,
                'temps_total' => $routeData['duration_minutes'] ?? null,
                'itineraire' => $this->formatDirections($routeData),
            ]
        );

        $livraison->update([
            'distance' => $routeData['distance_km'] ?? $livraison->distance,
            'distance_restante' => $routeData['distance_km'] ?? $livraison->distance_restante,
            'temps_estime' => $routeData['duration_minutes'] ?? $livraison->temps_estime,
            'temps_restant' => $routeData['duration_minutes'] ?? $livraison->temps_restant,
            'eta' => $eta,
        ]);

        return $livraison->fresh(['route', 'pointCollecte', 'livreur.user']);
    }

    private function originCoordinates(Livraison $livraison, ?DeliveryPosition $latestPosition): ?array
    {
        if ($latestPosition) {
            return ['lat' => (float) $latestPosition->latitude, 'lng' => (float) $latestPosition->longitude];
        }

        if ($livraison->livreur?->position_lat && $livraison->livreur?->position_lng) {
            return ['lat' => (float) $livraison->livreur->position_lat, 'lng' => (float) $livraison->livreur->position_lng];
        }

        return $this->pointCoordinates($livraison);
    }

    private function pointCoordinates(Livraison $livraison): ?array
    {
        if (! $livraison->pointCollecte?->latitude || ! $livraison->pointCollecte?->longitude) {
            return null;
        }

        return ['lat' => (float) $livraison->pointCollecte->latitude, 'lng' => (float) $livraison->pointCollecte->longitude];
    }

    private function fallbackRoute(array $origin, array $destination, Livraison $livraison): array
    {
        // Haversine gives a free geographic distance approximation between two GPS coordinates.
        $distance = $this->haversineDistance($origin['lat'], $origin['lng'], $destination['lat'], $destination['lng']);
        $baseDuration = (int) ceil(($distance / self::AVERAGE_CITY_SPEED_KMH) * 60);
        $duration = $this->adjustDurationForDeliveryContext($baseDuration, $livraison);

        return [
            'distance_km' => round($distance, 2),
            'duration_minutes' => max(1, $duration),
            'eta' => $this->estimateEta(max(1, $duration))?->toDateTimeString(),
            'overview_polyline' => null,
            'coordinates' => [$origin, $destination],
            'path' => [$origin, $destination],
            'provider' => 'leaflet_haversine',
            'raw_summary' => 'Trajet estime via OpenStreetMap',
        ];
    }

    private function adjustDurationForDeliveryContext(int $baseDuration, Livraison $livraison): int
    {
        $parcelAdjustment = max(0, $livraison->colis->count() - 1) * 3;
        $statusAdjustment = match ($livraison->statut) {
            'en_attente', 'assignee' => 8,
            'en_collecte' => 5,
            'en_route' => 0,
            default => 0,
        };
        $riskAdjustment = $livraison->retard_predit ? 10 : 0;

        return $baseDuration + $parcelAdjustment + $statusAdjustment + $riskAdjustment;
    }

    private function haversineDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371;
        $latDelta = deg2rad($lat2 - $lat1);
        $lngDelta = deg2rad($lng2 - $lng1);
        $a = sin($latDelta / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($lngDelta / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    private function emptyResult(): array
    {
        return [
            'distance_km' => null,
            'duration_minutes' => null,
            'eta' => null,
            'overview_polyline' => null,
            'coordinates' => [],
            'path' => [],
            'provider' => 'none',
            'raw_summary' => null,
        ];
    }
}
