<div class="space-y-8">
    <div class="space-y-3 text-center">
        <p class="font-label text-[11px] uppercase tracking-[0.32em] text-primary">Nova credencial</p>
        <h1 class="font-headline text-3xl font-black uppercase tracking-[0.2em] text-text sm:text-4xl">Redefinir Senha</h1>
        <p class="mx-auto max-w-md text-sm leading-6 text-text-muted">
            Defina uma nova senha para recuperar o acesso ao seu terminal.
        </p>
    </div>

    <form wire:submit="save" class="space-y-5">
        <input type="hidden" wire:model="form.token">

        <x-input label="E-mail" name="email" type="email" placeholder="voce@exemplo.com" wire:model="form.email">
            <span class="material-symbols-outlined text-xl">alternate_email</span>
        </x-input>

        <x-input label="Nova Senha" name="password" type="password" placeholder="••••••••" wire:model="form.password">
            <span class="material-symbols-outlined text-xl">lock_reset</span>
        </x-input>

        <x-input label="Confirmar Nova Senha" name="password_confirmation" type="password" placeholder="••••••••" wire:model="form.password_confirmation">
            <span class="material-symbols-outlined text-xl">verified_user</span>
        </x-input>

        <x-button type="submit" size="lg" class="w-full" icon="key" wire:loading.attr="disabled" wire:target="save">
            Atualizar Senha
        </x-button>
    </form>
</div>
