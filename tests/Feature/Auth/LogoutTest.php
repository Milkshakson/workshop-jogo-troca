<?php

use App\Models\User;

it('allows an authenticated user to log out', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

it('destroys the session after logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user);
    session()->put('combat_mode', 'live');
    $oldSessionId = session()->getId();

    $this->post(route('logout'))
        ->assertRedirect(route('login'));

    expect(session()->has('combat_mode'))->toBeFalse()
        ->and(session()->getId())->not->toBe($oldSessionId);
});

it('redirects the user to the login page after logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect(route('login'));
});

it('prevents a guest from accessing the logout route', function () {
    $this->post(route('logout'))
        ->assertRedirect(route('login'));
});
