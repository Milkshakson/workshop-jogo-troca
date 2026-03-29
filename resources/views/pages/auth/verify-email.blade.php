<div class="space-y-8 text-center">
    <div class="space-y-3">
        <p class="font-label text-[11px] uppercase tracking-[0.32em] text-primary">Verificação pendente</p>
        <h1 class="font-headline text-3xl font-black uppercase tracking-[0.2em] text-text sm:text-4xl">Confirme Seu E-mail</h1>
        <p class="mx-auto max-w-md text-sm leading-6 text-text-muted">
            Antes de acessar a arena, confirme o link enviado para o seu e-mail.
        </p>
    </div>

    <form method="POST" action="{{ route('verification.send') }}" class="space-y-4">
        @csrf

        <x-button type="submit" size="lg" class="w-full" icon="mark_email_read">
            Reenviar Link de Verificação
        </x-button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <x-button type="submit" variant="ghost" class="w-full" icon="logout">
            Sair da Sessão
        </x-button>
    </form>
</div>
