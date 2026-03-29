<?php

use App\Livewire\Pages\Auth\Register;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

it('renders the registration page successfully', function () {
    $this->get(route('register'))
        ->assertSuccessful()
        ->assertSee('Criar Conta');
});

it('allows a user to register with valid data', function () {
    Livewire::test(Register::class)
        ->set('form.username', 'pilotozero')
        ->set('form.email', 'pilotozero@example.com')
        ->set('form.password', 'senha-super-segura')
        ->set('form.password_confirmation', 'senha-super-segura')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('verification.notice'));

    $user = User::firstWhere('email', 'pilotozero@example.com');

    expect($user)->not->toBeNull()
        ->and($user->username)->toBe('pilotozero');

    $this->assertAuthenticatedAs($user);
});

it('fails registration with a duplicate username', function () {
    User::factory()->create(['username' => 'duplicado']);

    Livewire::test(Register::class)
        ->set('form.username', 'duplicado')
        ->set('form.email', 'novo@example.com')
        ->set('form.password', 'senha-super-segura')
        ->set('form.password_confirmation', 'senha-super-segura')
        ->call('save')
        ->assertHasErrors(['form.username' => ['unique']]);
});

it('fails registration with a duplicate email', function () {
    User::factory()->create(['email' => 'repetido@example.com']);

    Livewire::test(Register::class)
        ->set('form.username', 'outrojogador')
        ->set('form.email', 'repetido@example.com')
        ->set('form.password', 'senha-super-segura')
        ->set('form.password_confirmation', 'senha-super-segura')
        ->call('save')
        ->assertHasErrors(['form.email' => ['unique']]);
});

it('fails registration with a short username', function () {
    Livewire::test(Register::class)
        ->set('form.username', 'ab')
        ->set('form.email', 'novo@example.com')
        ->set('form.password', 'senha-super-segura')
        ->set('form.password_confirmation', 'senha-super-segura')
        ->call('save')
        ->assertHasErrors(['form.username' => ['min']]);
});

it('fails registration with a long username', function () {
    Livewire::test(Register::class)
        ->set('form.username', str_repeat('a', 21))
        ->set('form.email', 'novo@example.com')
        ->set('form.password', 'senha-super-segura')
        ->set('form.password_confirmation', 'senha-super-segura')
        ->call('save')
        ->assertHasErrors(['form.username' => ['max']]);
});

it('fails registration with a short password', function () {
    Livewire::test(Register::class)
        ->set('form.username', 'pilotozero')
        ->set('form.email', 'novo@example.com')
        ->set('form.password', 'curta')
        ->set('form.password_confirmation', 'curta')
        ->call('save')
        ->assertHasErrors(['form.password' => ['min']]);
});

it('fails registration with a mismatched password confirmation', function () {
    Livewire::test(Register::class)
        ->set('form.username', 'pilotozero')
        ->set('form.email', 'novo@example.com')
        ->set('form.password', 'senha-super-segura')
        ->set('form.password_confirmation', 'senha-diferente')
        ->call('save')
        ->assertHasErrors(['form.password' => ['confirmed']]);
});

it('fails registration with an invalid email format', function () {
    Livewire::test(Register::class)
        ->set('form.username', 'pilotozero')
        ->set('form.email', 'email-invalido')
        ->set('form.password', 'senha-super-segura')
        ->set('form.password_confirmation', 'senha-super-segura')
        ->call('save')
        ->assertHasErrors(['form.email' => ['email']]);
});

it('redirects the user to the e-mail verification notice after successful registration', function () {
    Livewire::test(Register::class)
        ->set('form.username', 'terminal01')
        ->set('form.email', 'terminal01@example.com')
        ->set('form.password', 'senha-super-segura')
        ->set('form.password_confirmation', 'senha-super-segura')
        ->call('save')
        ->assertRedirect(route('verification.notice'));
});

it('sends a verification email upon registration', function () {
    Notification::fake();

    Livewire::test(Register::class)
        ->set('form.username', 'pilotonotificado')
        ->set('form.email', 'pilotonotificado@example.com')
        ->set('form.password', 'senha-super-segura')
        ->set('form.password_confirmation', 'senha-super-segura')
        ->call('save');

    $user = User::firstWhere('email', 'pilotonotificado@example.com');

    Notification::assertSentTo($user, VerifyEmail::class);
});
