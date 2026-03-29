<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class UpdateProfileForm extends Form
{
    public ?User $user = null;

    #[Validate]
    public string $username = '';

    #[Validate]
    public string $email = '';

    protected function rules(): array
    {
        return [
            'username' => [
                'required',
                'string',
                'min:3',
                'max:20',
                Rule::unique(User::class, 'username')->ignore($this->user),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique(User::class, 'email')->ignore($this->user),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Informe seu nome de jogador.',
            'username.string' => 'Informe um nome de jogador válido.',
            'username.min' => 'O nome de jogador deve ter pelo menos 3 caracteres.',
            'username.max' => 'O nome de jogador deve ter no máximo 20 caracteres.',
            'username.unique' => 'Este nome de jogador já está em uso.',
            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',
        ];
    }

    public function setUser(User $user): void
    {
        $this->user = $user;
        $this->username = $user->username;
        $this->email = $user->email;
    }
}
