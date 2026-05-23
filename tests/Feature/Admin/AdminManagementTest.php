<?php

use App\Models\Client;
use App\Models\Colis;
use App\Models\Entreprise;
use App\Models\Livraison;
use App\Models\Livreur;
use App\Models\PointCollecte;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function adminUser(): User
{
    return User::factory()->create(['role' => 'admin']);
}

function deliveryFixture(): Livraison
{
    $entrepriseUser = User::factory()->create(['role' => 'entreprise']);
    $entreprise = Entreprise::create(['user_id' => $entrepriseUser->id, 'nom_entreprise' => 'Admin Test SARL', 'adresse' => 'Adresse', 'ville' => 'Casa']);
    $livreurUser = User::factory()->create(['role' => 'livreur']);
    $livreur = Livreur::create(['user_id' => $livreurUser->id, 'statut' => 'disponible']);
    $clientUser = User::factory()->create(['role' => 'client']);
    $client = Client::create(['user_id' => $clientUser->id, 'ville' => 'Rabat']);
    $point = PointCollecte::create(['nom' => 'Depot Admin', 'adresse' => 'Adresse', 'ville' => 'Casa']);
    $livraison = Livraison::create(['entreprise_id' => $entreprise->id, 'livreur_id' => $livreur->id, 'point_collecte_id' => $point->id, 'statut' => 'assignee']);
    Colis::create(['livraison_id' => $livraison->id, 'client_id' => $client->id, 'code_suivi' => 'SD-ADMIN-001', 'statut' => 'en_attente']);

    return $livraison;
}

test('admin can access admin dashboard', function () {
    $this->actingAs(adminUser())
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Tableau de bord administrateur');
});

test('non admin cannot access admin routes', function () {
    $user = User::factory()->create(['role' => 'client']);
    Client::create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->get(route('admin.users.index'))
        ->assertRedirect(route('dashboard'));
});

test('admin can list users', function () {
    $admin = adminUser();
    User::factory()->create(['name' => 'Utilisateur Visible']);

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertOk()
        ->assertSee('Utilisateur Visible');
});

test('admin can update user role and profile is created', function () {
    $admin = adminUser();
    $user = User::factory()->create(['role' => 'client']);
    Client::create(['user_id' => $user->id]);

    $this->actingAs($admin)
        ->put(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '0600000000',
            'role' => 'livreur',
        ])
        ->assertRedirect(route('admin.users.show', $user));

    expect($user->fresh()->role)->toBe('livreur');
    $this->assertDatabaseHas('livreurs', ['user_id' => $user->id]);
});

test('admin cannot delete himself', function () {
    $admin = adminUser();

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $admin))
        ->assertForbidden();

    $this->assertDatabaseHas('users', ['id' => $admin->id]);
});

test('admin can view all deliveries', function () {
    $admin = adminUser();
    $livraison = deliveryFixture();

    $this->actingAs($admin)
        ->get(route('admin.livraisons.index'))
        ->assertOk()
        ->assertSee('#'.$livraison->id);
});

test('admin can access statistics page', function () {
    $admin = adminUser();
    deliveryFixture();

    $this->actingAs($admin)
        ->get(route('admin.statistiques.index'))
        ->assertOk()
        ->assertSee('Statistiques');
});
