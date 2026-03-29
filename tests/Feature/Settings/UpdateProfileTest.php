<?php

use App\Livewire\Pages\Settings\Index;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

it('renders the settings page for an authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('settings'))
        ->assertSuccessful()
        ->assertSee('Configurações')
        ->assertSee('Salvar Perfil');
});

it('allows a user to update their username', function () {
    $user = User::factory()->create(['username' => 'piloto_antigo']);

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('profileForm.username', 'piloto_novo')
        ->set('profileForm.email', $user->email)
        ->call('updateProfile')
        ->assertHasNoErrors()
        ->assertRedirect(route('settings'));

    expect($user->refresh()->username)->toBe('piloto_novo')
        ->and($user->email_verified_at)->not->toBeNull();
});

it('allows a user to update their email and triggers reverification', function () {
    Notification::fake();

    $user = User::factory()->create([
        'email' => 'antigo@example.com',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('profileForm.username', $user->username)
        ->set('profileForm.email', 'novo@example.com')
        ->call('updateProfile')
        ->assertHasNoErrors()
        ->assertRedirect(route('settings'))
        ->assertSessionHas('success');

    expect($user->refresh()->email)->toBe('novo@example.com')
        ->and($user->email_verified_at)->toBeNull();

    Notification::assertSentTo($user->fresh(), VerifyEmail::class);
});

it('fails username update with a duplicate username', function () {
    User::factory()->create(['username' => 'piloto_existente']);
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('profileForm.username', 'piloto_existente')
        ->set('profileForm.email', $user->email)
        ->call('updateProfile')
        ->assertHasErrors(['profileForm.username' => ['unique']]);
});

it('fails email update with a duplicate email', function () {
    User::factory()->create(['email' => 'duplicado@example.com']);
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('profileForm.username', $user->username)
        ->set('profileForm.email', 'duplicado@example.com')
        ->call('updateProfile')
        ->assertHasErrors(['profileForm.email' => ['unique']]);
});

it('validates username length between three and twenty characters', function (string $username, string $rule) {
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('profileForm.username', $username)
        ->set('profileForm.email', $user->email)
        ->call('updateProfile')
        ->assertHasErrors(['profileForm.username' => [$rule]]);
})->with([
    'minimo' => ['ab', 'min'],
    'maximo' => [str_repeat('a', 21), 'max'],
]);
