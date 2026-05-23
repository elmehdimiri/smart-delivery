<?php

use App\Models\Client;
use App\Models\Colis;
use App\Models\DeliveryPosition;
use App\Models\Entreprise;
use App\Models\Livraison;
use App\Models\Livreur;
use App\Models\PointCollecte;
use App\Models\Route;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createLivreurAccount(string $email = 'livreur@example.com'): User
{
    $user = User::factory()->create([
        'email' => $email,
        'role' => 'livreur',
    ]);

    Livreur::create([
        'user_id' => $user->id,
        'vehicule' => 'Moto',
        'statut' => 'disponible',
    ]);

    return $user;
}

function createDeliveryForLivreur(User $livreurUser, string $statut = 'assignee'): array
{
    static $trackingSequence = 1;

    $entrepriseUser = User::factory()->create(['role' => 'entreprise']);
    $entreprise = Entreprise::create([
        'user_id' => $entrepriseUser->id,
        'nom_entreprise' => 'Atlas Test',
        'adresse' => 'Adresse entreprise',
        'ville' => 'Casablanca',
    ]);

    $clientUser = User::factory()->create(['role' => 'client']);
    $client = Client::create([
        'user_id' => $clientUser->id,
        'adresse' => 'Adresse client',
        'ville' => 'Rabat',
    ]);

    $point = PointCollecte::create([
        'nom' => 'Depot Test',
        'adresse' => 'Adresse depot',
        'ville' => 'Casablanca',
        'latitude' => 33.5731000,
        'longitude' => -7.5898000,
    ]);

    $livraison = Livraison::create([
        'entreprise_id' => $entreprise->id,
        'livreur_id' => $livreurUser->livreur->id,
        'point_collecte_id' => $point->id,
        'date_livraison' => now()->format('Y-m-d'),
        'statut' => $statut,
    ]);

    $colis = Colis::create([
        'livraison_id' => $livraison->id,
        'client_id' => $client->id,
        'code_suivi' => 'SD-20260509-ABC'.str_pad((string) $trackingSequence++, 3, '0', STR_PAD_LEFT),
        'statut' => 'en_attente',
    ]);

    Route::create(['livraison_id' => $livraison->id]);

    return compact('livraison', 'colis', 'client', 'entreprise');
}

test('livreur can access only assigned deliveries', function () {
    $livreurUser = createLivreurAccount('assigned@example.com');
    $otherLivreurUser = createLivreurAccount('other@example.com');
    $own = createDeliveryForLivreur($livreurUser)['livraison'];
    $other = createDeliveryForLivreur($otherLivreurUser)['livraison'];

    $this->actingAs($livreurUser)
        ->get(route('livreur.livraisons.index'))
        ->assertOk()
        ->assertSee('Livraison #'.$own->id)
        ->assertDontSee('Livraison #'.$other->id);
});

test('livreur cannot access another livreur delivery', function () {
    $livreurUser = createLivreurAccount('owner@example.com');
    $otherLivreurUser = createLivreurAccount('not-owner@example.com');
    $delivery = createDeliveryForLivreur($otherLivreurUser)['livraison'];

    $this->actingAs($livreurUser)
        ->get(route('livreur.livraisons.show', $delivery))
        ->assertForbidden();
});

test('livreur can update status with valid transition', function () {
    $livreurUser = createLivreurAccount();
    $livraison = createDeliveryForLivreur($livreurUser, 'assignee')['livraison'];

    $this->actingAs($livreurUser)
        ->patch(route('livreur.livraisons.update-status', $livraison), ['statut' => 'en_collecte'])
        ->assertRedirect(route('livreur.livraisons.show', $livraison));

    expect($livraison->fresh()->statut)->toBe('en_collecte');
    $this->assertDatabaseHas('colis', [
        'livraison_id' => $livraison->id,
        'statut' => 'collecte',
    ]);
});

test('invalid status transition is rejected', function () {
    $livreurUser = createLivreurAccount();
    $livraison = createDeliveryForLivreur($livreurUser, 'assignee')['livraison'];

    $this->actingAs($livreurUser)
        ->patch(route('livreur.livraisons.update-status', $livraison), ['statut' => 'livree'])
        ->assertStatus(422);
});

test('livreur can update GPS position', function () {
    $livreurUser = createLivreurAccount();
    $livraison = createDeliveryForLivreur($livreurUser)['livraison'];

    $this->actingAs($livreurUser)
        ->post(route('livreur.livraisons.update-position', $livraison), [
            'latitude' => 33.5731000,
            'longitude' => -7.5898000,
        ])
        ->assertRedirect(route('livreur.livraisons.show', $livraison));

    $this->assertDatabaseHas('delivery_positions', [
        'livraison_id' => $livraison->id,
        'livreur_id' => $livreurUser->livreur->id,
        'latitude' => 33.5731000,
        'longitude' => -7.5898000,
    ]);

    expect((float) $livreurUser->livreur->fresh()->position_lat)->toBe(33.5731);
});

test('public tracking page displays parcel information by code suivi', function () {
    $livreurUser = createLivreurAccount();
    $data = createDeliveryForLivreur($livreurUser);

    DeliveryPosition::create([
        'livraison_id' => $data['livraison']->id,
        'livreur_id' => $livreurUser->livreur->id,
        'latitude' => 33.5731000,
        'longitude' => -7.5898000,
        'recorded_at' => now(),
    ]);

    $this->get(route('tracking.show', $data['colis']->code_suivi))
        ->assertOk()
        ->assertSee($data['colis']->code_suivi)
        ->assertSee($data['entreprise']->nom_entreprise);
});

test('client notifications are created when delivery becomes en_route or livree', function () {
    $livreurUser = createLivreurAccount();
    $data = createDeliveryForLivreur($livreurUser, 'en_collecte');
    $livraison = $data['livraison'];
    $client = $data['client'];

    $this->actingAs($livreurUser)
        ->patch(route('livreur.livraisons.update-status', $livraison), ['statut' => 'en_route'])
        ->assertRedirect(route('livreur.livraisons.show', $livraison));

    $this->assertDatabaseHas('notifications', [
        'user_id' => $client->user_id,
        'livraison_id' => $livraison->id,
        'message' => 'Votre colis est en route.',
    ]);

    $this->actingAs($livreurUser)
        ->patch(route('livreur.livraisons.update-status', $livraison->fresh()), ['statut' => 'livree'])
        ->assertRedirect(route('livreur.livraisons.show', $livraison));

    $this->assertDatabaseHas('notifications', [
        'user_id' => $client->user_id,
        'livraison_id' => $livraison->id,
        'message' => 'Votre colis a ete livre avec succes.',
    ]);
});
