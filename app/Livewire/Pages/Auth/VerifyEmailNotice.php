<?php

namespace App\Livewire\Pages\Auth;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class VerifyEmailNotice extends Component
{
    public function render(): View
    {
        return view('pages.auth.verify-email')
            ->title('Verificar e-mail');
    }
}
