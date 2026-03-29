<div class="grid gap-4 xl:grid-cols-[minmax(0,1.5fr)_minmax(20rem,0.9fr)]">
    <x-card class="rounded-[2rem]">
        <x-slot:header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="space-y-2">
                    <p class="font-label text-[11px] uppercase tracking-[0.28em] text-primary">Arena TROCA</p>
                    <h2 class="font-headline text-3xl font-black uppercase tracking-[0.18em] text-text">
                        {{ $this->player->username }}
                    </h2>
                    <p class="text-sm text-text-muted">
                        Rank atual:
                        <span class="font-semibold text-text">{{ $this->currentRank?->name ?? 'Sem rank' }}</span>
                    </p>
                </div>

                <x-badge variant="success">{{ $this->currentRank?->name ?? 'Sem rank' }}</x-badge>
            </div>
        </x-slot:header>

        <div class="space-y-6">
            <div class="rounded-[1.75rem] border border-border-soft bg-surface-soft/80 p-5">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="font-label text-[11px] uppercase tracking-[0.24em] text-text-muted">Experiência total</p>
                        <p class="mt-2 font-headline text-4xl font-black uppercase tracking-[0.14em] text-primary">
                            {{ number_format($this->player->total_xp, 0, ',', '.') }} XP
                        </p>
                    </div>

                    @if ($this->nextRank)
                        <p class="text-sm text-text-muted">
                            Próximo rank:
                            <span class="font-semibold text-text">{{ $this->nextRank->name }}</span>
                            em {{ number_format($this->nextRank->min_xp, 0, ',', '.') }} XP
                        </p>
                    @else
                        <p class="text-sm font-semibold text-success">Rank máximo alcançado.</p>
                    @endif
                </div>

                <div class="mt-5 space-y-2">
                    <div class="h-3 overflow-hidden rounded-full bg-background/80">
                        <div
                            class="h-full rounded-full bg-primary shadow-[0_0_24px_rgb(151_169_255_/_0.45)] transition-all duration-500"
                            style="width: {{ $this->xpProgressPercentage }}%;"
                        ></div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs uppercase tracking-[0.18em] text-text-muted">
                        <span>{{ $this->currentRank?->name ?? 'Entrada' }}</span>
                        <span>{{ $this->xpProgressPercentage }}% concluído</span>
                        <span>{{ $this->nextRank?->name ?? 'Elite máxima' }}</span>
                    </div>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <a
                    href="{{ url('/arena/new-match') }}"
                    wire:navigate
                    class="inline-flex min-h-14 items-center justify-center gap-2 rounded-xl border border-primary/30 bg-primary px-7 text-sm font-headline font-bold uppercase tracking-[0.18em] text-primary-ink shadow-[0_0_28px_rgb(151_169_255_/_0.24)] transition-all duration-200 hover:border-primary/40 hover:bg-primary-strong hover:shadow-[0_0_36px_rgb(151_169_255_/_0.34)]"
                >
                    <span class="material-symbols-outlined text-[1.1rem]" aria-hidden="true">add_circle</span>
                    <span>Nova Partida</span>
                </a>

                @if ($this->ongoingMatch)
                    <a
                        href="{{ url('/arena/match/'.$this->ongoingMatch->id) }}"
                        wire:navigate
                        class="inline-flex min-h-14 items-center justify-center gap-2 rounded-xl border border-border-soft bg-surface-soft px-7 text-sm font-headline font-bold uppercase tracking-[0.18em] text-text shadow-[0_0_0_1px_rgb(255_255_255_/_0.02)] transition-all duration-200 hover:border-primary/30 hover:bg-surface-muted hover:shadow-[0_0_22px_rgb(151_169_255_/_0.12)]"
                    >
                        <span class="material-symbols-outlined text-[1.1rem]" aria-hidden="true">play_circle</span>
                        <span>Retomar Partida</span>
                    </a>
                @endif
            </div>
        </div>
    </x-card>

    <x-card class="rounded-[2rem]">
        <x-slot:header>
            <h2 class="font-headline text-xl font-bold uppercase tracking-[0.16em] text-text">Status da Arena</h2>
        </x-slot:header>

        <div class="space-y-4 text-sm text-text-muted">
            <div class="rounded-[1.5rem] border border-border-soft bg-surface-soft/70 p-4">
                <p class="font-label text-[11px] uppercase tracking-[0.24em] text-primary">Piloto</p>
                <p class="mt-2 font-headline text-lg font-bold uppercase tracking-[0.14em] text-text">{{ $this->player->username }}</p>
                <p class="mt-1">Preparado para configurar uma nova rodada estratégica.</p>
            </div>

            <div class="flex items-center justify-between rounded-2xl border border-border-soft bg-surface-soft/70 px-4 py-3">
                <span>Partida em andamento</span>
                <x-badge :variant="$this->ongoingMatch ? 'warning' : 'neutral'">
                    {{ $this->ongoingMatch ? 'Disponível' : 'Nenhuma' }}
                </x-badge>
            </div>

            <div class="flex items-center justify-between rounded-2xl border border-border-soft bg-surface-soft/70 px-4 py-3">
                <span>Progressão de rank</span>
                <x-badge variant="info">{{ $this->xpProgressPercentage }}%</x-badge>
            </div>
        </div>
    </x-card>
</div>
