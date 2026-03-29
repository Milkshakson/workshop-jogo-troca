<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class RegisterForm extends Form
{
    #[Validate('required|string|min:3|max:20|unique:users,username')]
    public string $username = '';

    #[Validate('required|email|unique:users,email')]
    public string $email = '';

    #[Validate('required|string|min:8|confirmed')]
    public string $password = '';

    public string $password_confirmation = '';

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
            'password.required' => 'Informe uma senha.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirmação da senha não confere.',
        ];
    }
}
