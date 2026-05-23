<?php

use App\Models\Client;
use App\Models\Colis;
use App\Models\DeliveryPosition;
use App\Models\Entreprise;
use App\Models\Livraison;
use App\Models\Livreur;
use App\Models\PointCollecte;
use App\Models\User;
use App\Services\DelayPredictionService;
use App\Services\RouteOptimizationService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function intelligentDeliveryFixture(string $status = 'en_route'): array
{
    $entrepriseUser = User::factory()->create(['role' => 'entreprise']);
    $entreprise = Entreprise::create(['user_id' => $entrepriseUser->id, 'nom_entreprise' => 'Smart Express', 'adresse' => 'Adresse', 'ville' => 'Casa']);
    $livreurUser = User::factory()->create(['role' => 'livreur']);
    $livreur = Livreur::create(['user_id' => $livreurUser->id, 'statut' => 'disponible', 'position_lat' => 33.5731, 'position_lng' => -7.5898]);
    $clientUser = User::factory()->create(['role' => 'client']);
    $client = Client::create(['user_id' => $clientUser->id, 'ville' => 'Casa']);
    $point = PointCollecte::create(['nom' => 'Depot Intelligent', 'adresse' => 'Adresse', 'ville' => 'Casa', 'latitude' => 33.5898860, 'longitude' => -7.6038690]);
    $livraison = Livraison::create([
        'entreprise_id' => $entreprise->id,
        'livreur_id' => $livreur->id,
        'point_collecte_id' => $point->id,
        'statut' => $status,
        'temps_estime' => 30,
        'distance' => 12,
    ]);
    $colis = Colis::create(['livraison_id' => $livraison->id, 'client_id' => $client->id, 'code_suivi' => 'SD-SMART-001', 'statut' => 'en_route']);
    $position = DeliveryPosition::create(['livraison_id' => $livraison->id, 'livreur_id' => $livreur->id, 'latitude' => 33.5731, 'longitude' => -7.5898, 'recorded_at' => now()]);

    return compact('livraison', 'colis', 'livreurUser', 'position');
}

test('route service calculates fallback route and eta', function () {
    $data = intelligentDeliveryFixture();
    $service = app(RouteOptimizationService::class);

    $route = $service->calculateRoute($data['livraison']->fresh(['pointCollecte', 'livreur']), $data['position']);
    $updated = $service->persistRoute($data['livraison'], $route);

    expect($route['distance_km'])->not->toBeNull();
    expect($route['duration_minutes'])->toBeGreaterThan(0);
    expect($updated->eta)->not->toBeNull();
    $this->assertDatabaseHas('routes', ['livraison_id' => $data['livraison']->id]);
});

test('delay prediction detects high risk when elapsed time exceeds estimate', function () {
    $data = intelligentDeliveryFixture();
    $livraison = $data['livraison'];
    $livraison->timestamps = false;
    $livraison->forceFill(['updated_at' => now()->subHours(2), 'temps_estime' => 10])->save();

    $prediction = app(DelayPredictionService::class)->predict($livraison->fresh(['colis']));

    expect($prediction['retard_predit'])->toBeTrue();
    expect($prediction['risk_level'])->toBe('eleve');
});

test('gps latest position endpoint includes eta and delay fields', function () {
    $data = intelligentDeliveryFixture();

    $this->actingAs($data['livreurUser'])
        ->getJson(route('livreur.livraisons.latest-position', $data['livraison']))
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['position', 'eta', 'temps_restant', 'distance_restante', 'delay_risk_level']);
});

test('tracking page and polling endpoint expose parcel intelligence', function () {
    $data = intelligentDeliveryFixture();

    $this->get(route('tracking.show', $data['colis']->code_suivi))
        ->assertOk()
        ->assertSee('Carte live de suivi')
        ->assertSee($data['colis']->code_suivi);

    $this->getJson(route('tracking.latest', $data['colis']->code_suivi))
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['colis_status', 'livraison_status', 'eta', 'retard_predit', 'delay_risk_level', 'position']);
});
