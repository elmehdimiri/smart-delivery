<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users are redirected to login after registration', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'phone' => '0600000000',
        'role' => 'client',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertGuest();
    $response
        ->assertRedirect(route('login', absolute: false))
        ->assertSessionHas('status', 'Compte créé avec succès. Veuillez vous connecter.');

    $user = User::where('email', 'test@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->role)->toBe('client')
        ->and($user->client)->not->toBeNull();
});

test('registered user can login afterward and is redirected to role dashboard', function () {
    $this->post('/register', [
        'name' => 'Entreprise Demo',
        'email' => 'entreprise.demo@example.com',
        'phone' => '0600000001',
        'role' => 'entreprise',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertGuest();

    $response = $this->post('/login', [
        'email' => 'entreprise.demo@example.com',
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('entreprise.dashboard', absolute: false));
});

test('public registration cannot create admin account', function () {
    $response = $this->post('/register', [
        'name' => 'Admin Public',
        'email' => 'admin.public@example.com',
        'phone' => '0600000002',
        'role' => 'admin',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('role');
    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['email' => 'admin.public@example.com']);
});
