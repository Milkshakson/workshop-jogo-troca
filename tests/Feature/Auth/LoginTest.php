<?php

use App\Livewire\Pages\Auth\Login;
use App\Models\User;
use Livewire\Livewire;

it('renders the login page successfully', function () {
    $this->get(route('login'))
        ->assertSuccessful()
        ->assertSee('Entrar');
});

it('allows a user to log in with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'piloto@example.com',
        'password' => 'senha-super-segura',
    ]);

    Livewire::test(Login::class)
        ->set('form.email', 'piloto@example.com')
        ->set('form.password', 'senha-super-segura')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect(route('arena'));

    $this->assertAuthenticatedAs($user);
});

it('fails login with a wrong password', function () {
    User::factory()->create([
        'email' => 'piloto@example.com',
        'password' => 'senha-super-segura',
    ]);

    Livewire::test(Login::class)
        ->set('form.email', 'piloto@example.com')
        ->set('form.password', 'senha-incorreta')
        ->call('authenticate')
        ->assertHasErrors(['form.email']);

    $this->assertGuest();
});

it('fails login with a non existent email', function () {
    Livewire::test(Login::class)
        ->set('form.email', 'inexistente@example.com')
        ->set('form.password', 'senha-super-segura')
        ->call('authenticate')
        ->assertHasErrors(['form.email']);

    $this->assertGuest();
});

it('sets a persistent session when remember me is selected', function () {
    $user = User::factory()->create([
        'email' => 'piloto@example.com',
        'password' => 'senha-super-segura',
        'remember_token' => null,
    ]);

    Livewire::test(Login::class)
        ->set('form.email', 'piloto@example.com')
        ->set('form.password', 'senha-super-segura')
        ->set('form.remember', true)
        ->call('authenticate')
        ->assertRedirect(route('arena'));

    expect($user->refresh()->remember_token)->not->toBeNull();
});

it('redirects an authenticated user to the arena dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('login'))
        ->assertRedirect(route('arena'));
});

it('redirects an already authenticated user accessing login to the arena', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/login')
        ->assertRedirect(route('arena'));
});
