<div class="grid gap-4 xl:grid-cols-[minmax(0,1.08fr)_minmax(0,0.92fr)]">
    <x-card class="rounded-[2rem]">
        <x-slot:header>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="space-y-2">
                    <p class="font-label text-[11px] uppercase tracking-[0.24em] text-primary">Conta do piloto</p>
                    <h1 class="font-headline text-3xl font-black uppercase tracking-[0.14em] text-text">Perfil</h1>
                    <p class="text-sm text-text-muted">Atualize seu nome de jogador e o e-mail usado para acessar a arena.</p>
                </div>

                <x-badge :variant="auth()->user()->hasVerifiedEmail() ? 'success' : 'warning'">
                    {{ auth()->user()->hasVerifiedEmail() ? 'E-mail verificado' : 'Verificação pendente' }}
                </x-badge>
            </div>
        </x-slot:header>

        <form wire:submit="updateProfile" class="space-y-5">
            <x-input label="Nome de Jogador" name="profileForm.username" type="text" placeholder="Ex: piloto_neon" wire:model="profileForm.username">
                <span class="material-symbols-outlined text-xl">person</span>
            </x-input>

            <x-input label="E-mail" name="profileForm.email" type="email" placeholder="voce@exemplo.com" wire:model="profileForm.email">
                <span class="material-symbols-outlined text-xl">alternate_email</span>
            </x-input>

            <div class="rounded-[1.5rem] border border-border-soft bg-surface-soft/70 p-4 text-sm leading-6 text-text-muted">
                Se você alterar o e-mail, a verificação será refeita automaticamente antes do acesso às áreas protegidas da arena.
            </div>

            <div class="flex justify-end">
                <x-button type="submit" size="lg" icon="save" wire:loading.attr="disabled" wire:target="updateProfile">
                    Salvar Perfil
                </x-button>
            </div>
        </form>
    </x-card>

    <x-card class="rounded-[2rem]">
        <x-slot:header>
            <div class="space-y-2">
                <p class="font-label text-[11px] uppercase tracking-[0.24em] text-primary">Segurança</p>
                <h2 class="font-headline text-3xl font-black uppercase tracking-[0.14em] text-text">Senha</h2>
                <p class="text-sm text-text-muted">Confirme sua senha atual para registrar uma nova credencial de acesso.</p>
            </div>
        </x-slot:header>

        <form wire:submit="updatePassword" class="space-y-5">
            <x-input label="Senha Atual" name="passwordForm.current_password" type="password" placeholder="••••••••" wire:model="passwordForm.current_password">
                <span class="material-symbols-outlined text-xl">lock</span>
            </x-input>

            <x-input label="Nova Senha" name="passwordForm.password" type="password" placeholder="••••••••" wire:model="passwordForm.password">
                <span class="material-symbols-outlined text-xl">password</span>
            </x-input>

            <x-input label="Confirmar Nova Senha" name="passwordForm.password_confirmation" type="password" placeholder="••••••••" wire:model="passwordForm.password_confirmation">
                <span class="material-symbols-outlined text-xl">verified_user</span>
            </x-input>

            <div class="rounded-[1.5rem] border border-warning/15 bg-warning/8 p-4 text-sm leading-6 text-text-muted">
                Use pelo menos 8 caracteres para manter sua conta protegida durante as partidas.
            </div>

            <div class="flex justify-end">
                <x-button type="submit" size="lg" icon="vpn_key" wire:loading.attr="disabled" wire:target="updatePassword">
                    Atualizar Senha
                </x-button>
            </div>
        </form>
    </x-card>
</div>
