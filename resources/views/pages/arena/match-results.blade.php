<div class="grid gap-6 xl:grid-cols-[minmax(0,1.25fr)_minmax(20rem,0.75fr)]">
    <x-card class="rounded-[2rem] xl:col-span-2" hover="false">
        <x-slot:header>
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="space-y-2">
                    <p class="font-label text-[11px] uppercase tracking-[0.24em] text-primary">Partida concluída</p>
                    <h1 class="font-headline text-3xl font-black uppercase tracking-[0.14em] text-text">{{ $this->resultLabel }}</h1>
                    <p class="text-sm text-text-muted">
                        Dificuldade {{ $this->match->difficultyTier->name }} • Partida #{{ $this->match->id }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a
                        href="{{ route('arena.match-setup') }}"
                        wire:navigate
                        class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl border border-primary/30 bg-primary px-5 text-xs font-headline font-bold uppercase tracking-[0.18em] text-primary-ink shadow-[0_0_28px_rgb(151_169_255_/_0.24)] transition-all duration-200 hover:border-primary/40 hover:bg-primary-strong hover:shadow-[0_0_36px_rgb(151_169_255_/_0.34)]"
                    >
                        <span class="material-symbols-outlined text-[1.1rem]" aria-hidden="true">replay</span>
                        <span>Jogar novamente</span>
                    </a>

                    <a
                        href="{{ route('arena') }}"
                        wire:navigate
                        class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl border border-border-soft bg-surface-soft px-5 text-xs font-headline font-bold uppercase tracking-[0.18em] text-text shadow-[0_0_0_1px_rgb(255_255_255_/_0.02)] transition-all duration-200 hover:border-primary/30 hover:bg-surface-muted hover:shadow-[0_0_22px_rgb(151_169_255_/_0.12)]"
                    >
                        <span class="material-symbols-outlined text-[1.1rem]" aria-hidden="true">arrow_back</span>
                        <span>Voltar para a arena</span>
                    </a>
                </div>
            </div>
        </x-slot:header>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-[1.6rem] border border-border-soft bg-surface-soft/70 p-5">
                <p class="font-label text-[11px] uppercase tracking-[0.24em] text-primary">Partida concluída</p>
                <p class="mt-2 font-headline text-xl font-black uppercase tracking-[0.12em] text-text">{{ $this->match->difficultyTier->name }}</p>
            </div>

            <div class="rounded-[1.6rem] border border-border-soft bg-surface-soft/70 p-5">
                <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Placar do jogador</p>
                <p class="mt-2 font-headline text-4xl font-black uppercase tracking-[0.12em] text-primary">{{ $this->match->player_score }}</p>
                <p class="mt-2 text-sm text-text-muted">{{ $this->match->player_cards_purchased }} cartas compradas</p>
            </div>

            <div class="rounded-[1.6rem] border border-border-soft bg-surface-soft/70 p-5">
                <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Placar da IA</p>
                <p class="mt-2 font-headline text-4xl font-black uppercase tracking-[0.12em] text-success">{{ $this->match->ai_score }}</p>
                <p class="mt-2 text-sm text-text-muted">{{ $this->match->ai_cards_purchased }} cartas compradas</p>
            </div>

            <div class="flex items-center justify-between rounded-[1.4rem] border border-border-soft bg-surface-soft/70 px-4 py-4">
                <span class="text-sm text-text-muted">XP conquistado</span>
                <span class="font-headline text-xl font-black uppercase tracking-[0.12em] text-warning">{{ $this->match->xp_earned }}</span>
            </div>
        </div>
    </x-card>

    <x-card class="rounded-[2rem]" hover="false">
        <x-slot:header>
            <h2 class="font-headline text-xl font-black uppercase tracking-[0.16em] text-text">Detalhamento do jogador</h2>
        </x-slot:header>

        <div class="space-y-3">
            @forelse ($this->playerPurchases as $purchase)
                <div class="grid gap-3 rounded-[1.4rem] border border-border-soft bg-surface-soft/70 p-4 md:grid-cols-4">
                    <div>
                        <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Carta</p>
                        <p class="mt-2 font-semibold text-text">{{ $purchase['card_label'] }}</p>
                    </div>

                    <div>
                        <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Estrelas</p>
                        <p class="mt-2 text-text">{{ $purchase['star_count'] }}</p>
                    </div>

                    <div>
                        <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Fichas restantes</p>
                        <p class="mt-2 text-text">{{ $purchase['remaining_tokens'] }}</p>
                    </div>

                    <div>
                        <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Pontos</p>
                        <p class="mt-2 font-headline text-lg font-black uppercase tracking-[0.12em] text-primary">{{ $purchase['points_scored'] }}</p>
                    </div>
                </div>
            @empty
                <p class="rounded-[1.4rem] border border-dashed border-border-soft bg-surface-soft/45 px-4 py-6 text-sm text-text-muted">
                    O jogador não comprou cartas nesta partida.
                </p>
            @endforelse
        </div>
    </x-card>

    <x-card class="rounded-[2rem]" hover="false">
        <x-slot:header>
            <h2 class="font-headline text-xl font-black uppercase tracking-[0.16em] text-text">Detalhamento da IA</h2>
        </x-slot:header>

        <div class="space-y-3">
            @forelse ($this->aiPurchases as $purchase)
                <div class="grid gap-3 rounded-[1.4rem] border border-border-soft bg-surface-soft/70 p-4 md:grid-cols-4">
                    <div>
                        <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Carta</p>
                        <p class="mt-2 font-semibold text-text">{{ $purchase['card_label'] }}</p>
                    </div>

                    <div>
                        <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Estrelas</p>
                        <p class="mt-2 text-text">{{ $purchase['star_count'] }}</p>
                    </div>

                    <div>
                        <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Fichas restantes</p>
                        <p class="mt-2 text-text">{{ $purchase['remaining_tokens'] }}</p>
                    </div>

                    <div>
                        <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Pontos</p>
                        <p class="mt-2 font-headline text-lg font-black uppercase tracking-[0.12em] text-success">{{ $purchase['points_scored'] }}</p>
                    </div>
                </div>
            @empty
                <p class="rounded-[1.4rem] border border-dashed border-border-soft bg-surface-soft/45 px-4 py-6 text-sm text-text-muted">
                    A IA não comprou cartas nesta partida.
                </p>
            @endforelse
        </div>
    </x-card>
</div>
