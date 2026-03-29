<?php

use App\Livewire\Pages\Auth\Login;
use App\Livewire\Pages\Settings\Index;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

it('allows a user to update their password with the correct current password', function () {
    $user = User::factory()->create([
        'password' => 'senha-atual-segura',
    ]);

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('passwordForm.current_password', 'senha-atual-segura')
        ->set('passwordForm.password', 'nova-senha-super-segura')
        ->set('passwordForm.password_confirmation', 'nova-senha-super-segura')
        ->call('updatePassword')
        ->assertHasNoErrors()
        ->assertRedirect(route('settings'))
        ->assertSessionHas('success', 'Senha atualizada com sucesso.');

    expect(Hash::check('nova-senha-super-segura', $user->refresh()->password))->toBeTrue();
});

it('fails password update with the wrong current password', function () {
    $user = User::factory()->create([
        'password' => 'senha-atual-segura',
    ]);

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('passwordForm.current_password', 'senha-incorreta')
        ->set('passwordForm.password', 'nova-senha-super-segura')
        ->set('passwordForm.password_confirmation', 'nova-senha-super-segura')
        ->call('updatePassword')
        ->assertHasErrors(['passwordForm.current_password' => ['current_password']]);

    expect(Hash::check('senha-atual-segura', $user->refresh()->password))->toBeTrue();
});

it('fails password update with a short new password', function () {
    $user = User::factory()->create([
        'password' => 'senha-atual-segura',
    ]);

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('passwordForm.current_password', 'senha-atual-segura')
        ->set('passwordForm.password', 'curta')
        ->set('passwordForm.password_confirmation', 'curta')
        ->call('updatePassword')
        ->assertHasErrors(['passwordForm.password' => ['min']]);
});

it('fails password update with a mismatched confirmation', function () {
    $user = User::factory()->create([
        'password' => 'senha-atual-segura',
    ]);

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('passwordForm.current_password', 'senha-atual-segura')
        ->set('passwordForm.password', 'nova-senha-super-segura')
        ->set('passwordForm.password_confirmation', 'confirmacao-diferente')
        ->call('updatePassword')
        ->assertHasErrors(['passwordForm.password' => ['confirmed']]);
});

it('actually changes the password and allows login with the new credential', function () {
    $user = User::factory()->create([
        'email' => 'piloto@example.com',
        'password' => 'senha-atual-segura',
    ]);

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('passwordForm.current_password', 'senha-atual-segura')
        ->set('passwordForm.password', 'nova-senha-super-segura')
        ->set('passwordForm.password_confirmation', 'nova-senha-super-segura')
        ->call('updatePassword');

    auth()->logout();

    Livewire::test(Login::class)
        ->set('form.email', 'piloto@example.com')
        ->set('form.password', 'nova-senha-super-segura')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect(route('arena'));

    $this->assertAuthenticatedAs($user->fresh());
});
