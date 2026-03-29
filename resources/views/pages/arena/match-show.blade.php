<div class="space-y-8">
    <section class="grid gap-4 xl:grid-cols-[minmax(0,1.1fr)_minmax(24rem,0.9fr)]">
        <x-card class="rounded-[2rem]">
            <x-slot:header>
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="space-y-2">
                        <p class="font-label text-[11px] uppercase tracking-[0.28em] text-primary">
                            Partida #{{ $this->match->id }}
                        </p>
                        <h1 class="font-headline text-3xl font-black uppercase tracking-[0.16em] text-text">
                            {{ $this->match->difficultyTier->name }}
                        </h1>
                        <p class="text-sm text-text-muted">
                            Status:
                            <span class="font-semibold text-text">{{ $this->match->matchStatus->name }}</span>
                        </p>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl border border-border-soft bg-surface-soft/70 px-4 py-3">
                            <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Turno atual</p>
                            <p class="mt-1 font-headline text-xl font-black uppercase tracking-[0.08em] text-primary">
                                {{ $this->match->current_turn_number }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-border-soft bg-surface-soft/70 px-4 py-3">
                            <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Próximo jogador</p>
                            <p class="mt-1 font-headline text-xl font-black uppercase tracking-[0.08em] text-success">
                                {{ $this->match->currentParticipantType?->name ?? 'Pendente' }}
                            </p>
                        </div>
                    </div>
                </div>
            </x-slot:header>

            <div class="space-y-6">
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach ($this->match->quotationCards as $quotationCard)
                        <div class="rounded-[1.6rem] border border-border-soft bg-surface-soft/70 p-5">
                            <div class="space-y-1">
                                <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">
                                    Cotação {{ $quotationCard->number }}
                                </p>
                                <h2 class="font-headline text-lg font-black uppercase tracking-[0.12em] text-text">
                                    {{ $quotationCard->name }}
                                </h2>
                            </div>

                            <div class="mt-4 space-y-3">
                                @foreach ($quotationCard->trades as $trade)
                                    <div class="flex items-center justify-between gap-3 rounded-2xl border border-border-soft/80 bg-background/40 px-4 py-3">
                                        <div class="flex flex-wrap items-center gap-2">
                                            @foreach ($trade->leftItems as $item)
                                                <span class="inline-flex items-center gap-2 rounded-full bg-surface px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-text">
                                                    <span>{{ $item->quantity }}x</span>
                                                    <x-token-dot :color="$item->tokenColor->slug" size="sm" />
                                                </span>
                                            @endforeach
                                        </div>

                                        <span class="material-symbols-outlined text-base text-primary" aria-hidden="true">swap_horiz</span>

                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            @foreach ($trade->rightItems as $item)
                                                <span class="inline-flex items-center gap-2 rounded-full bg-surface px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-text">
                                                    <span>{{ $item->quantity }}x</span>
                                                    <x-token-dot :color="$item->tokenColor->slug" size="sm" />
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="grid gap-4 xl:grid-cols-4">
                    @foreach ($this->match->compartments->sortBy('position') as $compartment)
                        @php
                            $faceUpCard = $compartment->faceUpCard;
                        @endphp

                        <div class="rounded-[1.8rem] border border-border-soft bg-surface-soft/70 p-5">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">
                                        Compartimento {{ $compartment->position }}
                                    </p>
                                    <p class="mt-1 text-sm text-text-muted">
                                        {{ $compartment->cards->where('is_purchased', false)->count() }} cartas restantes
                                    </p>
                                </div>

                                <span class="rounded-full border border-border-soft px-3 py-1 text-[11px] font-bold uppercase tracking-[0.18em] text-text-muted">
                                    Topo
                                </span>
                            </div>

                            @if ($faceUpCard)
                                <div class="mt-5 rounded-[1.5rem] border border-primary/20 bg-background/60 p-4">
                                    <p class="font-label text-[10px] uppercase tracking-[0.22em] text-primary">
                                        Carta {{ $faceUpCard->card->number }}
                                    </p>

                                    <div class="mt-4 flex flex-wrap gap-2">
                                        @foreach ($faceUpCard->card->tokens as $token)
                                            @foreach (range(1, $token->quantity) as $dotIndex)
                                                <x-token-dot
                                                    :color="$token->tokenColor->slug"
                                                    size="md"
                                                    wire:key="match-{{ $this->match->id }}-compartment-{{ $compartment->id }}-token-{{ $token->id }}-{{ $dotIndex }}"
                                                />
                                            @endforeach
                                        @endforeach
                                    </div>

                                    <div class="mt-4 flex items-center gap-1">
                                        @for ($starIndex = 1; $starIndex <= 2; $starIndex++)
                                            <span
                                                class="material-symbols-outlined text-lg {{ $starIndex <= $faceUpCard->card->star_count ? 'text-warning' : 'text-border-soft' }}"
                                                aria-hidden="true"
                                            >
                                                star
                                            </span>
                                        @endfor
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </x-card>

        <x-card class="rounded-[2rem]">
            <x-slot:header>
                <h2 class="font-headline text-xl font-black uppercase tracking-[0.16em] text-text">Inventário Inicial</h2>
            </x-slot:header>

            <div class="space-y-5">
                @foreach ($this->match->tokenInventories->groupBy(fn ($inventory) => $inventory->participantType->slug) as $participantSlug => $inventories)
                    <div class="rounded-[1.6rem] border border-border-soft bg-surface-soft/70 p-5">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Participante</p>
                                <h3 class="mt-1 font-headline text-lg font-black uppercase tracking-[0.12em] text-text">
                                    {{ $participantSlug === 'player' ? 'Jogador' : 'IA' }}
                                </h3>
                            </div>

                            <span class="rounded-full border border-border-soft px-3 py-1 text-[11px] font-bold uppercase tracking-[0.18em] text-text-muted">
                                0 fichas
                            </span>
                        </div>

                        <div class="mt-4 grid grid-cols-5 gap-3">
                            @foreach ($inventories->sortBy('token_color_id') as $inventory)
                                <div class="flex flex-col items-center gap-2 rounded-2xl border border-border-soft/80 bg-background/40 px-3 py-4">
                                    <x-token-dot :color="$inventory->tokenColor->slug" size="lg" />
                                    <span class="text-xs font-semibold uppercase tracking-[0.14em] text-text-muted">
                                        {{ $inventory->quantity }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </x-card>
    </section>
</div>
