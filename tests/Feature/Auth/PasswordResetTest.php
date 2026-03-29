<?php

use App\Livewire\Pages\Auth\ForgotPassword;
use App\Livewire\Pages\Auth\ResetPassword as ResetPasswordPage;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;

it('renders the forgot password page', function () {
    $this->get(route('password.request'))
        ->assertSuccessful()
        ->assertSee('Recuperar Senha');
});

it('sends a reset link for a valid email', function () {
    Notification::fake();

    $user = User::factory()->create(['email' => 'piloto@example.com']);

    Livewire::test(ForgotPassword::class)
        ->set('email', 'piloto@example.com')
        ->call('sendResetLink')
        ->assertHasNoErrors();

    Notification::assertSentTo($user, ResetPassword::class);
});

it('does not send a reset link for a non existent email without showing an error', function () {
    Notification::fake();

    Livewire::test(ForgotPassword::class)
        ->set('email', 'inexistente@example.com')
        ->call('sendResetLink')
        ->assertHasNoErrors();

    Notification::assertNothingSent();
});

it('allows a password to be reset with a valid token', function () {
    $user = User::factory()->create([
        'email' => 'piloto@example.com',
        'password' => 'senha-antiga',
    ]);

    $token = Password::broker()->createToken($user);

    Livewire::withQueryParams(['email' => 'piloto@example.com'])
        ->test(ResetPasswordPage::class, ['token' => $token])
        ->set('form.password', 'nova-senha-super-segura')
        ->set('form.password_confirmation', 'nova-senha-super-segura')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('login'));

    expect(Hash::check('nova-senha-super-segura', $user->refresh()->password))->toBeTrue();
});

it('fails password reset with an invalid token', function () {
    $user = User::factory()->create([
        'email' => 'piloto@example.com',
        'password' => 'senha-antiga',
    ]);

    Livewire::withQueryParams(['email' => 'piloto@example.com'])
        ->test(ResetPasswordPage::class, ['token' => 'token-invalido'])
        ->set('form.password', 'nova-senha-super-segura')
        ->set('form.password_confirmation', 'nova-senha-super-segura')
        ->call('save')
        ->assertHasErrors(['form.email']);

    expect(Hash::check('senha-antiga', $user->refresh()->password))->toBeTrue();
});

it('fails password reset with an expired token', function () {
    $user = User::factory()->create([
        'email' => 'piloto@example.com',
        'password' => 'senha-antiga',
    ]);

    $token = Password::broker()->createToken($user);

    DB::table(config('auth.passwords.users.table'))
        ->where('email', 'piloto@example.com')
        ->update([
            'created_at' => now()->subMinutes(config('auth.passwords.users.expire') + 1),
        ]);

    Livewire::withQueryParams(['email' => 'piloto@example.com'])
        ->test(ResetPasswordPage::class, ['token' => $token])
        ->set('form.password', 'nova-senha-super-segura')
        ->set('form.password_confirmation', 'nova-senha-super-segura')
        ->call('save')
        ->assertHasErrors(['form.email']);

    expect(Hash::check('senha-antiga', $user->refresh()->password))->toBeTrue();
});

it('redirects the user to login after a successful reset', function () {
    $user = User::factory()->create(['email' => 'piloto@example.com']);
    $token = Password::broker()->createToken($user);

    Livewire::withQueryParams(['email' => 'piloto@example.com'])
        ->test(ResetPasswordPage::class, ['token' => $token])
        ->set('form.password', 'nova-senha-super-segura')
        ->set('form.password_confirmation', 'nova-senha-super-segura')
        ->call('save')
        ->assertRedirect(route('login'));
});
