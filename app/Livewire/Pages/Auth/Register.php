<?php

namespace App\Livewire\Pages\Auth;

use App\Livewire\Forms\RegisterForm;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class Register extends Component
{
    public RegisterForm $form;

    public function save(): void
    {
        $validated = $this->form->validate();

        $user = User::create($validated);

        event(new Registered($user));

        auth()->login($user);
        session()->regenerate();

        $this->redirect(route('verification.notice'));
    }

    public function render(): View
    {
        return view('pages.auth.register')
            ->title('Criar conta');
    }
}
