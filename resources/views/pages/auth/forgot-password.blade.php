<div class="space-y-8">
    <div class="space-y-3 text-center">
        <p class="font-label text-[11px] uppercase tracking-[0.32em] text-primary">Recuperação segura</p>
        <h1 class="font-headline text-3xl font-black uppercase tracking-[0.2em] text-text sm:text-4xl">Recuperar Senha</h1>
        <p class="mx-auto max-w-md text-sm leading-6 text-text-muted">
            Informe seu e-mail para receber um link de redefinição.
        </p>
    </div>

    <form wire:submit="sendResetLink" class="space-y-5">
        <x-input label="E-mail" name="email" type="email" placeholder="voce@exemplo.com" wire:model="email">
            <span class="material-symbols-outlined text-xl">mail</span>
        </x-input>

        <x-button type="submit" size="lg" class="w-full" icon="outgoing_mail" wire:loading.attr="disabled" wire:target="sendResetLink">
            Enviar Link
        </x-button>
    </form>

    <div class="border-t border-border-soft pt-6 text-center text-sm text-text-muted">
        Lembrou a senha?
        <a href="{{ route('login') }}" wire:navigate class="font-semibold text-primary transition hover:text-primary-strong">Voltar para o login</a>
    </div>
</div>
