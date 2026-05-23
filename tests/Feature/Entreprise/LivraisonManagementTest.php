<?php

use App\Models\Client;
use App\Models\Entreprise;
use App\Models\Livraison;
use App\Models\Livreur;
use App\Models\PointCollecte;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createEntrepriseAccount(string $email = 'entreprise@example.com'): User
{
    $user = User::factory()->create([
        'email' => $email,
        'role' => 'entreprise',
    ]);

    Entreprise::create([
        'user_id' => $user->id,
        'nom_entreprise' => 'Entreprise Test',
        'adresse' => 'Adresse Test',
        'ville' => 'Casablanca',
    ]);

    return $user;
}

function createClientAccount(string $email = 'client@example.com'): Client
{
    $user = User::factory()->create([
        'email' => $email,
        'role' => 'client',
    ]);

    return Client::create([
        'user_id' => $user->id,
        'adresse' => 'Adresse Client',
        'ville' => 'Rabat',
    ]);
}

test('entreprise can access its dashboard', function () {
    $user = createEntrepriseAccount();

    $this->actingAs($user)
        ->get(route('entreprise.dashboard'))
        ->assertOk()
        ->assertSee('Tableau de bord entreprise');
});

test('entreprise can list only its own deliveries', function () {
    $user = createEntrepriseAccount('owner@example.com');
    $otherUser = createEntrepriseAccount('other@example.com');
    $point = PointCollecte::create([
        'nom' => 'Depot Test',
        'adresse' => 'Adresse Depot',
        'ville' => 'Casablanca',
    ]);

    $ownLivraison = Livraison::create([
        'entreprise_id' => $user->entreprise->id,
        'point_collecte_id' => $point->id,
        'statut' => 'en_attente',
    ]);

    $otherLivraison = Livraison::create([
        'entreprise_id' => $otherUser->entreprise->id,
        'point_collecte_id' => $point->id,
        'statut' => 'en_attente',
    ]);

    $this->actingAs($user)
        ->get(route('entreprise.livraisons.index'))
        ->assertOk()
        ->assertSee('#'.$ownLivraison->id)
        ->assertDontSee('#'.$otherLivraison->id);
});

test('entreprise can create a livraison with colis', function () {
    $user = createEntrepriseAccount();
    $client = createClientAccount();
    $livreurUser = User::factory()->create(['role' => 'livreur']);
    $livreur = Livreur::create([
        'user_id' => $livreurUser->id,
        'vehicule' => 'Moto',
        'statut' => 'disponible',
    ]);
    $point = PointCollecte::create([
        'nom' => 'Depot Test',
        'adresse' => 'Adresse Depot',
        'ville' => 'Casablanca',
    ]);

    $response = $this->actingAs($user)->post(route('entreprise.livraisons.store'), [
        'point_collecte_id' => $point->id,
        'date_livraison' => now()->addDay()->format('Y-m-d'),
        'livreur_id' => $livreur->id,
        'distance' => 12.5,
        'temps_estime' => 35,
        'colis' => [
            [
                'client_id' => $client->id,
                'poids' => 2.4,
                'type' => 'Document',
                'description' => 'Contrat client',
            ],
        ],
    ]);

    $livraison = Livraison::first();

    $response->assertRedirect(route('entreprise.livraisons.show', $livraison));
    expect($livraison->statut)->toBe('assignee');
    $this->assertDatabaseHas('colis', [
        'livraison_id' => $livraison->id,
        'client_id' => $client->id,
        'type' => 'Document',
    ]);
    $this->assertDatabaseHas('routes', [
        'livraison_id' => $livraison->id,
    ]);
});

test('non entreprise users cannot access entreprise delivery routes', function () {
    $clientUser = User::factory()->create(['role' => 'client']);
    Client::create([
        'user_id' => $clientUser->id,
        'adresse' => 'Adresse Client',
        'ville' => 'Rabat',
    ]);

    $this->actingAs($clientUser)
        ->get(route('entreprise.livraisons.index'))
        ->assertRedirect(route('dashboard'));
});
