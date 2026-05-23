<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Colis;
use App\Models\Entreprise;
use App\Models\DeliveryPosition;
use App\Models\Livraison;
use App\Models\Livreur;
use App\Models\Notification;
use App\Models\PointCollecte;
use App\Models\Route;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    private const PASSWORD = 'password';

    /**
     * Create a realistic Moroccan logistics dataset for final-year demos.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->removePreviousDemoDeliveries();
            $this->removeUnusedLegacyDemoPoints();

            $admin = $this->upsertUser('Admin', 'admin@smartdelivery.com', '0600000000', 'admin');
            $entreprises = $this->seedEntreprises();
            $livreurs = $this->seedLivreurs();
            $clients = $this->seedClients();
            $points = $this->seedPointsCollecte();

            $this->seedLivraisons($entreprises, $livreurs, $clients, $points);

            $this->command?->info('');
            $this->command?->info('Smart Delivery demo data ready.');
            $this->command?->line('Admin: '.$admin->email.' / '.self::PASSWORD);
            $this->command?->line('Entreprises: entreprise1@smartdelivery.com ... entreprise3@smartdelivery.com / '.self::PASSWORD);
            $this->command?->line('Livreurs: livreur1@smartdelivery.com ... livreur6@smartdelivery.com / '.self::PASSWORD);
            $this->command?->line('Clients: client1@smartdelivery.com ... client12@smartdelivery.com / '.self::PASSWORD);
            $this->command?->line('Tracking demo: SD-2026-0001 ... SD-2026-0035');
        });
    }

    private function removePreviousDemoDeliveries(): void
    {
        $livraisonIds = Colis::query()
            ->where('code_suivi', 'like', 'SD-2026-%')
            ->pluck('livraison_id')
            ->unique()
            ->values();

        if ($livraisonIds->isEmpty()) {
            return;
        }

        Notification::query()->whereIn('livraison_id', $livraisonIds)->delete();
        Livraison::query()->whereIn('id', $livraisonIds)->delete();
    }

    private function removeUnusedLegacyDemoPoints(): void
    {
        PointCollecte::query()
            ->whereIn('nom', [
                'Depot Casablanca Centre',
                'Hub Rabat Agdal',
                'Point Marrakech Gueliz',
                'Station Tanger Ville',
                'Depot Fes Atlas',
            ])
            ->doesntHave('livraisons')
            ->delete();
    }

    private function seedEntreprises(): array
    {
        $data = [
            ['Atlas Distribution', 'entreprise1@smartdelivery.com', '0522000101', '24 Boulevard Zerktouni', 'Casablanca'],
            ['Maghreb Fresh Logistics', 'entreprise2@smartdelivery.com', '0524000202', 'Avenue Mohammed VI, Gueliz', 'Marrakech'],
            ['Nord Express Services', 'entreprise3@smartdelivery.com', '0539000303', 'Avenue Pasteur', 'Tanger'],
        ];

        return collect($data)->map(function (array $item): Entreprise {
            [$name, $email, $phone, $adresse, $ville] = $item;
            $user = $this->upsertUser($name, $email, $phone, 'entreprise');

            return Entreprise::updateOrCreate(
                ['user_id' => $user->id],
                ['nom_entreprise' => $name, 'adresse' => $adresse, 'ville' => $ville]
            );
        })->all();
    }

    private function seedLivreurs(): array
    {
        $data = [
            ['Yassine El Fassi', 'livreur1@smartdelivery.com', '0611000001', 'Moto Honda 125cc', 'occupe'],
            ['Karim Benjelloun', 'livreur2@smartdelivery.com', '0611000002', 'Fourgon Renault Kangoo', 'occupe'],
            ['Hicham Ait Lahcen', 'livreur3@smartdelivery.com', '0611000003', 'Scooter electrique', 'disponible'],
            ['Mounir Tazi', 'livreur4@smartdelivery.com', '0611000004', 'Moto Yamaha 150cc', 'occupe'],
            ['Reda Mansouri', 'livreur5@smartdelivery.com', '0611000005', 'Fourgon Dacia Dokker', 'disponible'],
            ['Othmane Saidi', 'livreur6@smartdelivery.com', '0611000006', 'Moto Peugeot Tweet', 'inactif'],
        ];

        return collect($data)->map(function (array $item): Livreur {
            [$name, $email, $phone, $vehicule, $statut] = $item;
            $user = $this->upsertUser($name, $email, $phone, 'livreur');

            return Livreur::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'vehicule' => $vehicule,
                    'statut' => $statut,
                    'position_lat' => 33.5898860,
                    'position_lng' => -7.6038690,
                ]
            );
        })->all();
    }

    private function seedClients(): array
    {
        $data = [
            ['Sara El Amrani', 'client1@smartdelivery.com', '0622000001', 'Rue Socrate, Maarif', 'Casablanca'],
            ['Youssef Benali', 'client2@smartdelivery.com', '0622000002', 'Avenue Fal Ould Oumeir, Agdal', 'Rabat'],
            ['Nadia Idrissi', 'client3@smartdelivery.com', '0622000003', 'Rue Ibn Aicha, Gueliz', 'Marrakech'],
            ['Omar Tazi', 'client4@smartdelivery.com', '0622000004', 'Avenue Pasteur', 'Tanger'],
            ['Imane Alaoui', 'client5@smartdelivery.com', '0622000005', 'Route Immouzer', 'Fès'],
            ['Mehdi Berrada', 'client6@smartdelivery.com', '0622000006', 'Avenue Hassan II', 'Casablanca'],
            ['Salma Rachidi', 'client7@smartdelivery.com', '0622000007', 'Hay Riad', 'Rabat'],
            ['Amine Chraibi', 'client8@smartdelivery.com', '0622000008', 'Sidi Ghanem', 'Marrakech'],
            ['Lina El Harrak', 'client9@smartdelivery.com', '0622000009', 'Malabata', 'Tanger'],
            ['Anas Boukili', 'client10@smartdelivery.com', '0622000010', 'Ville Nouvelle', 'Fès'],
            ['Hajar Alaami', 'client11@smartdelivery.com', '0622000011', 'Ain Sebaa', 'Casablanca'],
            ['Rim Bennani', 'client12@smartdelivery.com', '0622000012', 'Souissi', 'Rabat'],
        ];

        return collect($data)->map(function (array $item): Client {
            [$name, $email, $phone, $adresse, $ville] = $item;
            $user = $this->upsertUser($name, $email, $phone, 'client');

            return Client::updateOrCreate(
                ['user_id' => $user->id],
                ['adresse' => $adresse, 'ville' => $ville]
            );
        })->all();
    }

    private function seedPointsCollecte(): array
    {
        $points = [
            ['Entrepôt Casablanca Centre', 'Boulevard Zerktouni', 'Casablanca', 33.5898860, -7.6038690],
            ['Entrepôt Ain Sebaa', 'Zone Industrielle Ain Sebaa', 'Casablanca', 33.6151830, -7.5348530],
            ['Point Collecte Maarif', 'Rue Al Fourat, Maarif', 'Casablanca', 33.5803560, -7.6369090],
            ['Dépôt Rabat Agdal', 'Avenue de France, Agdal', 'Rabat', 34.0021040, -6.8498130],
            ['Dépôt Marrakech Gueliz', 'Rue Yougoslavie, Gueliz', 'Marrakech', 31.6341600, -8.0086400],
            ['Hub Tanger Centre', 'Avenue Mohammed VI', 'Tanger', 35.7594650, -5.8339540],
            ['Hub Fès Ville Nouvelle', 'Avenue Hassan II', 'Fès', 34.0331300, -5.0002800],
            ['Point Collecte Hay Riad', 'Avenue Annakhil, Hay Riad', 'Rabat', 33.9547700, -6.8799500],
        ];

        return collect($points)->map(fn (array $point): PointCollecte => PointCollecte::updateOrCreate(
            ['nom' => $point[0]],
            ['adresse' => $point[1], 'ville' => $point[2], 'latitude' => $point[3], 'longitude' => $point[4]]
        ))->all();
    }

    private function seedLivraisons(array $entreprises, array $livreurs, array $clients, array $points): void
    {
        $statuses = [
            'en_attente', 'assignee', 'en_collecte', 'en_route', 'livree',
            'annulee', 'en_route', 'assignee', 'livree', 'en_collecte',
            'en_attente', 'en_route', 'livree', 'assignee', 'annulee',
            'en_collecte', 'en_route', 'livree', 'en_attente', 'assignee',
        ];
        $parcelCounts = [2, 1, 2, 3, 1, 2, 2, 1, 3, 2, 1, 2, 2, 1, 2, 2, 1, 2, 2, 1];
        $types = ['Documents', 'Colis standard', 'Produits alimentaires', 'Materiel informatique', 'Mode', 'Pieces detachees'];
        $destinations = $this->destinationCoordinates();
        $trackingIndex = 1;

        foreach ($statuses as $index => $status) {
            $point = $points[$index % count($points)];
            $entreprise = $entreprises[$index % count($entreprises)];
            $livreur = $status === 'en_attente' ? null : $livreurs[$index % count($livreurs)];
            $destination = $destinations[$index % count($destinations)];
            $route = $this->buildRouteData($point, $destination, $index);
            $isDelayed = in_array($index, [3, 6, 11, 16], true);
            $eta = $this->etaForStatus($status, (int) $route['duration_minutes'], $index);

            $livraison = Livraison::create([
                'entreprise_id' => $entreprise->id,
                'livreur_id' => $livreur?->id,
                'point_collecte_id' => $point->id,
                'date_livraison' => now()->copy()->addDays(($index % 7) - 2)->toDateString(),
                'statut' => $status,
                'distance' => $route['distance_km'],
                'distance_restante' => $status === 'livree' ? 0 : round($route['distance_km'] * $this->remainingRatio($status), 2),
                'temps_estime' => $route['duration_minutes'],
                'temps_restant' => $status === 'livree' ? 0 : (int) ceil($route['duration_minutes'] * $this->remainingRatio($status)),
                'eta' => $eta,
                'retard_predit' => $isDelayed,
                'delay_risk_level' => $isDelayed ? ($index % 2 === 0 ? 'moyen' : 'eleve') : 'faible',
            ]);

            Route::create([
                'livraison_id' => $livraison->id,
                'distance_totale' => $route['distance_km'],
                'temps_total' => $route['duration_minutes'],
                'itineraire' => $route,
            ]);

            for ($parcel = 0; $parcel < $parcelCounts[$index]; $parcel++) {
                $client = $clients[($index + $parcel) % count($clients)];

                Colis::create([
                    'livraison_id' => $livraison->id,
                    'client_id' => $client->id,
                    'poids' => round(0.5 + (($index + $parcel) % 8) * 0.65, 2),
                    'type' => $types[($index + $parcel) % count($types)],
                    'description' => 'Expédition demo Smart Delivery vers '.$destination['city'],
                    'code_suivi' => 'SD-2026-'.str_pad((string) $trackingIndex, 4, '0', STR_PAD_LEFT),
                    'statut' => $this->parcelStatus($status),
                ]);

                $trackingIndex++;
            }

            if ($livreur && in_array($status, ['en_route', 'livree'], true)) {
                $this->seedGpsPositions($livraison, $livreur, $route['coordinates'], $status);
            }

            $this->seedNotifications($livraison, $status, $isDelayed);
        }
    }

    private function upsertUser(string $name, string $email, string $phone, string $role): User
    {
        return User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'phone' => $phone,
                'role' => $role,
                'password' => Hash::make(self::PASSWORD),
            ]
        );
    }

    private function destinationCoordinates(): array
    {
        return [
            ['city' => 'Casablanca Maarif', 'lat' => 33.5803560, 'lng' => -7.6369090],
            ['city' => 'Rabat Agdal', 'lat' => 34.0021040, 'lng' => -6.8498130],
            ['city' => 'Marrakech Gueliz', 'lat' => 31.6341600, 'lng' => -8.0086400],
            ['city' => 'Tanger Malabata', 'lat' => 35.7743210, 'lng' => -5.7841480],
            ['city' => 'Fès Ville Nouvelle', 'lat' => 34.0331300, 'lng' => -5.0002800],
            ['city' => 'Casablanca Ain Diab', 'lat' => 33.5950620, 'lng' => -7.6847750],
            ['city' => 'Rabat Hay Riad', 'lat' => 33.9547700, 'lng' => -6.8799500],
            ['city' => 'Marrakech Sidi Ghanem', 'lat' => 31.6693720, 'lng' => -8.0475360],
        ];
    }

    private function buildRouteData(PointCollecte $point, array $destination, int $index): array
    {
        $origin = ['lat' => (float) $point->latitude, 'lng' => (float) $point->longitude];
        $end = ['lat' => (float) $destination['lat'], 'lng' => (float) $destination['lng']];
        $mid = [
            'lat' => round(($origin['lat'] + $end['lat']) / 2 + (($index % 3) - 1) * 0.018, 7),
            'lng' => round(($origin['lng'] + $end['lng']) / 2 + (($index % 4) - 2) * 0.014, 7),
        ];
        $coordinates = [$origin, $mid, $end];
        $distance = $this->routeDistance($coordinates);
        $duration = max(12, (int) ceil(($distance / 35) * 60) + (($index % 4) * 4));

        return [
            'distance_km' => round($distance, 2),
            'duration_minutes' => $duration,
            'eta' => now()->copy()->addMinutes($duration)->toDateTimeString(),
            'coordinates' => $coordinates,
            'path' => $coordinates,
            'provider' => 'demo_leaflet_haversine',
            'raw_summary' => 'Trajet demo estime via OpenStreetMap entre '.$point->ville.' et '.$destination['city'],
        ];
    }

    private function seedGpsPositions(Livraison $livraison, Livreur $livreur, array $coordinates, string $status): void
    {
        [$start, $mid, $end] = $coordinates;
        $steps = $status === 'livree' ? 5 : 4;
        $lastPoint = null;

        for ($step = 1; $step <= $steps; $step++) {
            $ratio = $status === 'livree' ? $step / $steps : min(0.82, $step / ($steps + 1));
            $from = $ratio < 0.5 ? $start : $mid;
            $to = $ratio < 0.5 ? $mid : $end;
            $localRatio = $ratio < 0.5 ? $ratio * 2 : ($ratio - 0.5) * 2;
            $lastPoint = [
                'lat' => round($from['lat'] + (($to['lat'] - $from['lat']) * $localRatio), 7),
                'lng' => round($from['lng'] + (($to['lng'] - $from['lng']) * $localRatio), 7),
            ];

            DeliveryPosition::create([
                'livraison_id' => $livraison->id,
                'livreur_id' => $livreur->id,
                'latitude' => $lastPoint['lat'],
                'longitude' => $lastPoint['lng'],
                'recorded_at' => now()->copy()->subMinutes(($steps - $step) * 8),
            ]);
        }

        if ($status === 'en_route' && $lastPoint) {
            $livreur->update([
                'position_lat' => $lastPoint['lat'],
                'position_lng' => $lastPoint['lng'],
                'statut' => 'occupe',
            ]);
        }
    }

    private function seedNotifications(Livraison $livraison, string $status, bool $isDelayed): void
    {
        $livraison->loadMissing('colis.client.user');
        $users = $livraison->colis->pluck('client.user')->filter()->unique('id')->values();

        foreach ($users as $user) {
            $messages = [];

            if ($status === 'en_route') {
                $messages[] = 'Votre colis est en route. ETA mise a jour disponible sur Smart Delivery.';
            }

            if ($status === 'livree') {
                $messages[] = 'Votre colis a ete livre avec succes.';
            }

            if ($isDelayed) {
                $messages[] = 'Retard predit sur votre livraison. Nouvelle ETA en cours de suivi.';
            }

            if ($livraison->eta && in_array($status, ['assignee', 'en_collecte', 'en_route'], true)) {
                $messages[] = 'ETA mise a jour: '.$livraison->eta->format('d/m/Y H:i').'.';
            }

            foreach (array_unique($messages) as $message) {
                Notification::create([
                    'user_id' => $user->id,
                    'livraison_id' => $livraison->id,
                    'message' => $message,
                    'lu' => $status === 'livree',
                    'date_envoi' => now()->subMinutes(rand(5, 240)),
                ]);
            }
        }
    }

    private function routeDistance(array $coordinates): float
    {
        $distance = 0;

        for ($index = 1; $index < count($coordinates); $index++) {
            $previous = $coordinates[$index - 1];
            $current = $coordinates[$index];
            $distance += $this->haversineDistance($previous['lat'], $previous['lng'], $current['lat'], $current['lng']);
        }

        return $distance;
    }

    private function haversineDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371;
        $latDelta = deg2rad($lat2 - $lat1);
        $lngDelta = deg2rad($lng2 - $lng1);
        $a = sin($latDelta / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($lngDelta / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    private function etaForStatus(string $status, int $duration, int $index): ?Carbon
    {
        return match ($status) {
            'en_attente' => now()->copy()->addHours(3 + ($index % 5)),
            'assignee' => now()->copy()->addMinutes($duration + 35),
            'en_collecte' => now()->copy()->addMinutes($duration + 20),
            'en_route' => now()->copy()->addMinutes(max(10, (int) ceil($duration * 0.55))),
            'livree' => now()->copy()->subHours(1 + ($index % 4)),
            default => null,
        };
    }

    private function remainingRatio(string $status): float
    {
        return match ($status) {
            'en_attente' => 1,
            'assignee' => 0.95,
            'en_collecte' => 0.8,
            'en_route' => 0.45,
            'livree' => 0,
            default => 0,
        };
    }

    private function parcelStatus(string $livraisonStatus): string
    {
        return match ($livraisonStatus) {
            'en_collecte' => 'collecte',
            'en_route' => 'en_route',
            'livree' => 'livre',
            default => 'en_attente',
        };
    }
}
