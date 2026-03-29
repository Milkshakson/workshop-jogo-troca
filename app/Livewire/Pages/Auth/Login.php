<?php

namespace App\Livewire\Pages\Auth;

use App\Livewire\Forms\LoginForm;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class Login extends Component
{
    public LoginForm $form;

    public function authenticate(): void
    {
        $this->form->validate();

        if (! auth()->attempt([
            'email' => $this->form->email,
            'password' => $this->form->password,
        ], $this->form->remember)) {
            $this->addError('form.email', 'As credenciais informadas não conferem.');

            return;
        }

        session()->regenerate();

        $this->redirect(route('arena'), navigate: true);
    }

    public function render(): View
    {
        return view('pages.auth.login')
            ->title('Entrar');
    }
}
