<div class="space-y-8">
    <div class="space-y-3 text-center">
        <p class="font-label text-[11px] uppercase tracking-[0.32em] text-primary">Acesso autorizado</p>
        <h1 class="font-headline text-3xl font-black uppercase tracking-[0.2em] text-text sm:text-4xl">Entrar</h1>
        <p class="mx-auto max-w-md text-sm leading-6 text-text-muted">
            Conecte-se ao terminal da arena para continuar sua campanha.
        </p>
    </div>

    <form wire:submit="authenticate" class="space-y-5">
        <x-input label="E-mail" name="email" type="email" placeholder="voce@exemplo.com" wire:model="form.email">
            <span class="material-symbols-outlined text-xl">alternate_email</span>
        </x-input>

        <div class="space-y-2">
            <div class="flex items-center justify-between px-1">
                <label for="password" class="font-label text-[10px] font-bold uppercase tracking-[0.22em] text-text-muted">Senha</label>
                <a href="{{ route('password.request') }}" wire:navigate class="text-[11px] font-semibold uppercase tracking-[0.16em] text-primary transition hover:text-primary-strong">
                    Esqueceu a senha?
                </a>
            </div>

            <x-input name="password" type="password" placeholder="••••••••" wire:model="form.password">
                <span class="material-symbols-outlined text-xl">lock</span>
            </x-input>
        </div>

        <label class="flex items-center gap-3 rounded-2xl border border-border-soft px-4 py-3 text-sm text-text-muted">
            <input type="checkbox" wire:model="form.remember" class="size-4 rounded border-border-soft bg-surface-soft text-primary focus:ring-primary/40">
            <span>Manter minha sessão ativa</span>
        </label>

        <x-button type="submit" size="lg" class="w-full" icon="login" wire:loading.attr="disabled" wire:target="authenticate">
            Entrar na Arena
        </x-button>
    </form>

    <div class="border-t border-border-soft pt-6 text-center text-sm text-text-muted">
        Ainda não tem conta?
        <a href="{{ route('register') }}" wire:navigate class="font-semibold text-primary transition hover:text-primary-strong">Criar agora</a>
    </div>
</div>
