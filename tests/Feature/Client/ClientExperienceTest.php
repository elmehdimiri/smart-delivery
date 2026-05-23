<?php

use App\Models\Client;
use App\Models\Colis;
use App\Models\DeliveryPosition;
use App\Models\Entreprise;
use App\Models\Livraison;
use App\Models\Livreur;
use App\Models\Notification;
use App\Models\PointCollecte;
use App\Models\Route;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createClientExperienceUser(string $email = 'client-experience@example.com'): User
{
    $user = User::factory()->create([
        'email' => $email,
        'role' => 'client',
        'phone' => '0600000000',
    ]);

    Client::create([
        'user_id' => $user->id,
        'adresse' => 'Maarif, Casablanca',
        'ville' => 'Casablanca',
    ]);

    return $user;
}

function createClientExperienceDelivery(User $clientUser, string $trackingCode = 'SD-CLIENT-001', string $status = 'en_route'): Livraison
{
    $entrepriseUser = User::factory()->create(['role' => 'entreprise']);
    $entreprise = Entreprise::create([
        'user_id' => $entrepriseUser->id,
        'nom_entreprise' => 'Atlas Client Demo',
        'adresse' => 'Boulevard Zerktouni',
        'ville' => 'Casablanca',
    ]);

    $livreurUser = User::factory()->create(['role' => 'livreur']);
    $livreur = Livreur::create([
        'user_id' => $livreurUser->id,
        'vehicule' => 'Moto 125cc',
        'statut' => 'occupe',
        'position_lat' => 33.58,
        'position_lng' => -7.61,
    ]);

    $point = PointCollecte::create([
        'nom' => 'Point Client Test',
        'adresse' => 'Rue Test',
        'ville' => 'Casablanca',
        'latitude' => 33.5898860,
        'longitude' => -7.6038690,
    ]);

    $livraison = Livraison::create([
        'entreprise_id' => $entreprise->id,
        'livreur_id' => $livreur->id,
        'point_collecte_id' => $point->id,
        'date_livraison' => now()->toDateString(),
        'statut' => $status,
        'eta' => now()->addHour(),
        'retard_predit' => false,
        'delay_risk_level' => 'faible',
    ]);

    Colis::create([
        'livraison_id' => $livraison->id,
        'client_id' => $clientUser->client->id,
        'code_suivi' => $trackingCode,
        'statut' => $status === 'livree' ? 'livre' : 'en_route',
    ]);

    Route::create([
        'livraison_id' => $livraison->id,
        'distance_totale' => 12.4,
        'temps_total' => 35,
        'itineraire' => ['coordinates' => [['lat' => 33.58, 'lng' => -7.61], ['lat' => 33.59, 'lng' => -7.62]]],
    ]);

    DeliveryPosition::create([
        'livraison_id' => $livraison->id,
        'livreur_id' => $livreur->id,
        'latitude' => 33.58,
        'longitude' => -7.61,
        'recorded_at' => now(),
    ]);

    return $livraison;
}

test('client can access premium dashboard', function () {
    $clientUser = createClientExperienceUser();
    createClientExperienceDelivery($clientUser);

    $this->actingAs($clientUser)
        ->get(route('client.dashboard'))
        ->assertOk()
        ->assertSee('Espace client')
        ->assertSee('Total colis');
});

test('client sees only own livraisons', function () {
    $clientUser = createClientExperienceUser('owner@example.com');
    $otherClientUser = createClientExperienceUser('other-client@example.com');
    $ownLivraison = createClientExperienceDelivery($clientUser, 'SD-CLIENT-OWN');
    $otherLivraison = createClientExperienceDelivery($otherClientUser, 'SD-CLIENT-OTHER');

    $this->actingAs($clientUser)
        ->get(route('client.livraisons.index'))
        ->assertOk()
        ->assertSee('SD-CLIENT-OWN')
        ->assertDontSee('SD-CLIENT-OTHER');

    $this->actingAs($clientUser)
        ->get(route('client.livraisons.show', $ownLivraison))
        ->assertOk()
        ->assertSee('SD-CLIENT-OWN');

    $this->actingAs($clientUser)
        ->get(route('client.livraisons.show', $otherLivraison))
        ->assertForbidden();
});

test('non client is redirected away from client routes', function () {
    $entrepriseUser = User::factory()->create(['role' => 'entreprise']);

    $this->actingAs($entrepriseUser)
        ->get(route('client.livraisons.index'))
        ->assertRedirect(route('dashboard', absolute: false));
});

test('client can access and mark notifications as read', function () {
    $clientUser = createClientExperienceUser();
    $livraison = createClientExperienceDelivery($clientUser);
    $notification = Notification::create([
        'user_id' => $clientUser->id,
        'livraison_id' => $livraison->id,
        'message' => 'Votre colis est en route.',
        'lu' => false,
        'date_envoi' => now(),
    ]);

    $this->actingAs($clientUser)
        ->get(route('client.notifications.index'))
        ->assertOk()
        ->assertSee('Votre colis est en route.');

    $this->actingAs($clientUser)
        ->patch(route('client.notifications.read', $notification))
        ->assertRedirect();

    expect($notification->fresh()->lu)->toBeTrue();
});

test('client profile page displays account information', function () {
    $clientUser = createClientExperienceUser();
    createClientExperienceDelivery($clientUser);

    $this->actingAs($clientUser)
        ->get(route('client.profile.show'))
        ->assertOk()
        ->assertSee('Profil client')
        ->assertSee($clientUser->email);
});
