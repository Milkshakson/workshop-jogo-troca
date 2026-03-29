<?php

namespace App\Livewire\Pages\Auth;

use App\Livewire\Forms\ResetPasswordForm;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class ResetPassword extends Component
{
    public ResetPasswordForm $form;

    public function mount(string $token): void
    {
        $this->form->token = $token;
        $this->form->email = request()->string('email')->toString();
    }

    public function save(): void
    {
        $validated = $this->form->validate();

        $status = Password::reset(
            $validated,
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            $this->addError('form.email', 'Não foi possível redefinir a senha com este link.');

            return;
        }

        session()->flash('success', 'Sua senha foi redefinida com sucesso.');

        $this->redirect(route('login'), navigate: true);
    }

    public function render(): View
    {
        return view('pages.auth.reset-password')
            ->title('Redefinir senha');
    }
}
