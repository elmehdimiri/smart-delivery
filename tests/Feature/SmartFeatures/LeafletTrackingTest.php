<?php

use App\Models\Client;
use App\Models\Colis;
use App\Models\DeliveryPosition;
use App\Models\Entreprise;
use App\Models\Livraison;
use App\Models\Livreur;
use App\Models\PointCollecte;
use App\Models\User;
use App\Services\RouteOptimizationService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function leafletDeliveryFixture(): array
{
    $entrepriseUser = User::factory()->create(['role' => 'entreprise']);
    $entreprise = Entreprise::create(['user_id' => $entrepriseUser->id, 'nom_entreprise' => 'Leaflet Express', 'adresse' => 'Adresse', 'ville' => 'Casa']);
    $livreurUser = User::factory()->create(['role' => 'livreur']);
    $livreur = Livreur::create(['user_id' => $livreurUser->id, 'statut' => 'disponible', 'position_lat' => 33.5731, 'position_lng' => -7.5898]);
    $clientUser = User::factory()->create(['role' => 'client']);
    $client = Client::create(['user_id' => $clientUser->id, 'ville' => 'Casa']);
    $point = PointCollecte::create(['nom' => 'Depot Leaflet', 'adresse' => 'Adresse', 'ville' => 'Casa', 'latitude' => 33.5898860, 'longitude' => -7.6038690]);
    $livraison = Livraison::create(['entreprise_id' => $entreprise->id, 'livreur_id' => $livreur->id, 'point_collecte_id' => $point->id, 'statut' => 'en_route']);
    $colis = Colis::create(['livraison_id' => $livraison->id, 'client_id' => $client->id, 'code_suivi' => 'SD-LEAFLET-001', 'statut' => 'en_route']);
    $position = DeliveryPosition::create(['livraison_id' => $livraison->id, 'livreur_id' => $livreur->id, 'latitude' => 33.5731, 'longitude' => -7.5898, 'recorded_at' => now()]);

    return compact('livraison', 'colis', 'livreurUser', 'position');
}

test('route optimization calculates distance and eta without api key', function () {
    config(['services.google_maps.key' => null]);
    $data = leafletDeliveryFixture();
    $service = app(RouteOptimizationService::class);

    $route = $service->calculateRoute($data['livraison']->fresh(['pointCollecte', 'livreur', 'colis']), $data['position']);
    $updated = $service->persistRoute($data['livraison'], $route);

    expect($route['provider'])->toBe('leaflet_haversine');
    expect($route['distance_km'])->toBeGreaterThan(0);
    expect($route['duration_minutes'])->toBeGreaterThan(0);
    expect($route['coordinates'])->toHaveCount(2);
    expect($updated->eta)->not->toBeNull();
});

test('tracking page loads leaflet map without google maps key', function () {
    config(['services.google_maps.key' => null]);
    $data = leafletDeliveryFixture();
    app(RouteOptimizationService::class)->persistRoute(
        $data['livraison'],
        app(RouteOptimizationService::class)->calculateRoute($data['livraison']->fresh(['pointCollecte', 'livreur', 'colis']), $data['position'])
    );

    $this->get(route('tracking.show', $data['colis']->code_suivi))
        ->assertOk()
        ->assertSee('Leaflet/OpenStreetMap')
        ->assertSee('unpkg.com/leaflet')
        ->assertDontSee('maps.googleapis.com');
});

test('latest gps endpoint still works for leaflet polling', function () {
    $data = leafletDeliveryFixture();

    $this->actingAs($data['livreurUser'])
        ->getJson(route('livreur.livraisons.latest-position', $data['livraison']))
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['position' => ['latitude', 'longitude', 'recorded_at'], 'eta', 'delay_risk_level']);
});

test('leaflet map view renders fallback message when coordinates are missing', function () {
    $entrepriseUser = User::factory()->create(['role' => 'entreprise']);
    $entreprise = Entreprise::create(['user_id' => $entrepriseUser->id, 'nom_entreprise' => 'No GPS', 'adresse' => 'Adresse', 'ville' => 'Casa']);
    $clientUser = User::factory()->create(['role' => 'client']);
    $client = Client::create(['user_id' => $clientUser->id]);
    $point = PointCollecte::create(['nom' => 'Depot sans GPS', 'adresse' => 'Adresse', 'ville' => 'Casa']);
    $livraison = Livraison::create(['entreprise_id' => $entreprise->id, 'point_collecte_id' => $point->id, 'statut' => 'en_attente']);
    $colis = Colis::create(['livraison_id' => $livraison->id, 'client_id' => $client->id, 'code_suivi' => 'SD-NOGPS-001', 'statut' => 'en_attente']);

    $this->get(route('tracking.show', $colis->code_suivi))
        ->assertOk()
        ->assertSee('Coordonnees non disponibles pour afficher la carte.');
});
