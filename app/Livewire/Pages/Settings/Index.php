<?php

namespace App\Livewire\Pages\Settings;

use App\Livewire\Forms\UpdatePasswordForm;
use App\Livewire\Forms\UpdateProfileForm;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public UpdateProfileForm $profileForm;

    public UpdatePasswordForm $passwordForm;

    public User $player;

    public function mount(): void
    {
        $this->player = auth()->user();
        $this->profileForm->setUser($this->player);
    }

    public function updateProfile(): void
    {
        $validated = $this->profileForm->validate();
        $emailChanged = $validated['email'] !== $this->player->email;

        $this->player->forceFill([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'email_verified_at' => $emailChanged ? null : $this->player->email_verified_at,
        ])->save();

        if ($emailChanged) {
            $this->player->sendEmailVerificationNotification();
        }

        session()->flash(
            'success',
            $emailChanged
                ? 'Perfil atualizado. Confirmamos a alteração do e-mail e enviamos um novo link de verificação.'
                : 'Perfil atualizado com sucesso.'
        );

        $this->redirect(route('settings'), navigate: true);
    }

    public function updatePassword(): void
    {
        $validated = $this->passwordForm->validate();

        $this->player->update([
            'password' => $validated['password'],
        ]);

        $this->passwordForm->resetFields();

        session()->flash('success', 'Senha atualizada com sucesso.');

        $this->redirect(route('settings'), navigate: true);
    }

    public function render(): View
    {
        return view('pages.settings.index', [
            'sidebarCurrent' => 'settings',
            'topbarTitle' => 'Configurações',
            'topbarSubtitle' => 'Atualize seus dados de acesso e mantenha sua conta pronta para a próxima partida.',
        ])->title('Configurações');
    }
}
