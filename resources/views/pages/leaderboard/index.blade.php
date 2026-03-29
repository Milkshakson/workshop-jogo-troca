<x-card class="rounded-[2rem]" hover="false">
    <x-slot:header>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-2">
                <p class="font-label text-[11px] uppercase tracking-[0.24em] text-primary">Ranking global</p>
                <h1 class="font-headline text-3xl font-black uppercase tracking-[0.14em] text-text">Leaderboard TROCA</h1>
                <p class="text-sm text-text-muted">Jogadores ordenados por XP total com estatísticas consolidadas das partidas concluídas.</p>
            </div>

            <x-badge variant="info">{{ $this->players->total() }} pilotos</x-badge>
        </div>
    </x-slot:header>

    <div class="space-y-3">
        @foreach ($this->players as $player)
            @php($isCurrentPlayer = $player->id === auth()->id())
            @php($position = ($this->players->currentPage() - 1) * $this->players->perPage() + $loop->iteration)

            <div
                wire:key="leaderboard-player-{{ $player->id }}"
                data-current-player="{{ $isCurrentPlayer ? 'true' : 'false' }}"
                data-player-username="{{ $player->username }}"
                data-completed-matches="{{ $player->completed_matches_count }}"
                data-total-wins="{{ $player->player_wins_count }}"
                class="{{ $isCurrentPlayer ? 'border-primary/35 bg-primary/10 shadow-[0_0_32px_rgb(151_169_255_/_0.12)]' : 'border-border-soft bg-surface-soft/70' }} grid gap-4 rounded-[1.5rem] border p-4 lg:grid-cols-[5rem_minmax(0,1.4fr)_repeat(3,minmax(0,0.7fr))_minmax(0,0.8fr)] lg:items-center"
            >
                <div class="flex items-center gap-3">
                    <div class="flex size-12 items-center justify-center rounded-2xl border border-border-soft bg-background/80 font-headline text-lg font-black uppercase tracking-[0.12em] text-text">
                        #{{ $position }}
                    </div>

                    @if ($isCurrentPlayer)
                        <x-badge variant="success">Você</x-badge>
                    @endif
                </div>

                <div class="min-w-0">
                    <p class="truncate font-headline text-lg font-bold uppercase tracking-[0.12em] text-text">{{ $player->username }}</p>
                    <p class="mt-1 text-sm text-text-muted">{{ $player->playerRank?->name ?? 'Sem rank' }}</p>
                </div>

                <div>
                    <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Partidas</p>
                    <p class="mt-2 font-semibold text-text">{{ $player->completed_matches_count }} partidas</p>
                </div>

                <div>
                    <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Vitórias</p>
                    <p class="mt-2 font-semibold text-text">{{ $player->player_wins_count }} vitórias</p>
                </div>

                <div>
                    <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Rank</p>
                    <p class="mt-2 font-semibold text-text">{{ $player->playerRank?->name ?? 'Sem rank' }}</p>
                </div>

                <div class="lg:text-right">
                    <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">XP total</p>
                    <p class="mt-2 font-headline text-2xl font-black uppercase tracking-[0.12em] text-primary">{{ number_format($player->total_xp, 0, ',', '.') }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $this->players->links() }}
    </div>
</x-card>
