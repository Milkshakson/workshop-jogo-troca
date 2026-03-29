<?php

use App\Models\User;

it('redirects an unauthenticated user to login when accessing the arena', function () {
    $this->get(route('arena'))
        ->assertRedirect(route('login'));
});

it('allows an authenticated user to access the arena', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('arena'))
        ->assertSuccessful()
        ->assertSee('Arena TROCA');
});

it('redirects an unverified user to the verification notice', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->get(route('arena'))
        ->assertRedirect(route('verification.notice'));
});
