<?php

namespace App\Livewire\Pages\Auth;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.guest')]
class ForgotPassword extends Component
{
    #[Validate('required|email')]
    public string $email = '';

    public function sendResetLink(): void
    {
        $this->validate(
            messages: [
                'email.required' => 'Informe seu e-mail.',
                'email.email' => 'Informe um e-mail válido.',
            ],
        );

        Password::sendResetLink(['email' => $this->email]);

        session()->flash('success', 'Se existir uma conta com este e-mail, enviaremos um link para redefinição.');

        $this->reset('email');
    }

    public function render(): View
    {
        return view('pages.auth.forgot-password')
            ->title('Recuperar senha');
    }
}
