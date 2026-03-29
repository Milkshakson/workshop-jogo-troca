<div class="space-y-8">
    <div class="space-y-3 text-center">
        <p class="font-label text-[11px] uppercase tracking-[0.32em] text-primary">Cadastro de piloto</p>
        <h1 class="font-headline text-3xl font-black uppercase tracking-[0.2em] text-text sm:text-4xl">Criar Conta</h1>
        <p class="mx-auto max-w-md text-sm leading-6 text-text-muted">
            Assuma sua identidade na arena TROCA e desbloqueie seu terminal tático.
        </p>
    </div>

    <form wire:submit="save" class="space-y-5">
        <x-input label="Nome de Jogador" name="username" type="text" placeholder="Ex: piloto_neon" wire:model="form.username">
            <span class="material-symbols-outlined text-xl">person</span>
        </x-input>

        <x-input label="E-mail" name="email" type="email" placeholder="voce@exemplo.com" wire:model="form.email">
            <span class="material-symbols-outlined text-xl">alternate_email</span>
        </x-input>

        <x-input label="Senha" name="password" type="password" placeholder="••••••••" wire:model="form.password">
            <span class="material-symbols-outlined text-xl">lock</span>
        </x-input>

        <x-input label="Confirmar Senha" name="password_confirmation" type="password" placeholder="••••••••" wire:model="form.password_confirmation">
            <span class="material-symbols-outlined text-xl">verified_user</span>
        </x-input>

        <div class="rounded-2xl border border-success/15 bg-success/8 px-4 py-3 text-xs leading-6 text-text-muted">
            Seu e-mail será verificado antes do acesso completo à arena.
        </div>

        <x-button type="submit" size="lg" class="w-full" icon="arrow_forward" wire:loading.attr="disabled" wire:target="save">
            Criar Conta
        </x-button>
    </form>

    <div class="border-t border-border-soft pt-6 text-center text-sm text-text-muted">
        Já possui registro?
        <a href="{{ route('login') }}" wire:navigate class="font-semibold text-primary transition hover:text-primary-strong">Entrar na arena</a>
    </div>
</div>
