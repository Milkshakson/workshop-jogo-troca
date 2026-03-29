<div class="space-y-8">
    <section class="space-y-4">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-2">
                <p class="font-label text-[11px] uppercase tracking-[0.28em] text-primary">Nova Partida</p>
                <h1 class="font-headline text-3xl font-black uppercase tracking-[0.16em] text-text sm:text-4xl">
                    Configure sua mesa tática
                </h1>
                <p class="max-w-3xl text-sm leading-6 text-text-muted">
                    Selecione duas cotações ativas para a rodada e defina o nível de desafio que vai reger a partida.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <span class="rounded-full border border-primary/25 bg-primary/10 px-4 py-2 font-label text-[11px] font-bold uppercase tracking-[0.22em] text-primary">
                    {{ count($this->selectedQuotationCardIds) }}/2 Selecionadas
                </span>

                @if ($this->ongoingMatch)
                    <span class="rounded-full border border-warning/25 bg-warning/10 px-4 py-2 font-label text-[11px] font-bold uppercase tracking-[0.22em] text-warning">
                        Partida em andamento detectada
                    </span>
                @endif
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            @foreach ($this->quotationCards as $quotationCard)
                @php
                    $isSelected = in_array($quotationCard->id, $this->selectedQuotationCardIds, true);
                @endphp

                <button
                    type="button"
                    wire:click="toggleQuotationCardSelection({{ $quotationCard->id }})"
                    wire:key="quotation-card-{{ $quotationCard->id }}"
                    @class([
                        'group flex h-full flex-col gap-4 rounded-[1.6rem] border p-5 text-left transition-all duration-200',
                        'border-primary bg-primary/10 shadow-[0_0_28px_rgb(151_169_255_/_0.15)]' => $isSelected,
                        'border-border-soft bg-surface/90 hover:-translate-y-1 hover:border-primary/20 hover:bg-surface-soft' => ! $isSelected,
                    ])
                >
                    <div class="flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <p class="font-label text-[10px] font-bold uppercase tracking-[0.24em] text-text-muted">
                                Cotação {{ $quotationCard->number }}
                            </p>
                            <h2 class="font-headline text-lg font-black uppercase tracking-[0.12em] text-text">
                                {{ $quotationCard->name }}
                            </h2>
                        </div>

                        <span class="material-symbols-outlined text-xl {{ $isSelected ? 'text-primary' : 'text-text-muted' }}" aria-hidden="true">
                            {{ $isSelected ? 'check_circle' : 'radio_button_unchecked' }}
                        </span>
                    </div>

                    <p class="min-h-10 text-sm leading-6 text-text-muted">{{ $quotationCard->description }}</p>

                    <div class="space-y-3">
                        @foreach ($quotationCard->trades as $trade)
                            <div class="rounded-2xl border border-border-soft/80 bg-surface-soft/70 px-4 py-3">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex flex-wrap items-center gap-2">
                                        @foreach ($trade->leftItems as $item)
                                            <span class="inline-flex items-center gap-2 rounded-full border border-border-soft/80 bg-background/70 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-text">
                                                <span>{{ $item->quantity }}x</span>
                                                <x-token-dot :color="$item->tokenColor->slug" size="sm" />
                                                <span>{{ $item->tokenColor->name }}</span>
                                            </span>
                                        @endforeach
                                    </div>

                                    <span class="material-symbols-outlined text-base text-primary" aria-hidden="true">swap_horiz</span>

                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        @foreach ($trade->rightItems as $item)
                                            <span class="inline-flex items-center gap-2 rounded-full border border-border-soft/80 bg-background/70 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-text">
                                                <span>{{ $item->quantity }}x</span>
                                                <x-token-dot :color="$item->tokenColor->slug" size="sm" />
                                                <span>{{ $item->tokenColor->name }}</span>
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </button>
            @endforeach
        </div>
    </section>

    <section class="space-y-4">
        <div class="space-y-2">
            <p class="font-label text-[11px] uppercase tracking-[0.28em] text-primary">Nível de desafio</p>
            <h2 class="font-headline text-2xl font-black uppercase tracking-[0.14em] text-text">Escolha sua dificuldade</h2>
        </div>

        <div class="grid gap-4 xl:grid-cols-3">
            @foreach ($this->difficultyTiers as $difficultyTier)
                @php
                    $isSelected = $this->selectedDifficultyTierId === $difficultyTier->id;
                @endphp

                <button
                    type="button"
                    wire:click="selectDifficultyTier({{ $difficultyTier->id }})"
                    wire:key="difficulty-tier-{{ $difficultyTier->id }}"
                    @class([
                        'flex h-full flex-col gap-5 rounded-[1.8rem] border p-6 text-left transition-all duration-200',
                        'border-primary bg-primary/10 shadow-[0_0_28px_rgb(151_169_255_/_0.15)]' => $isSelected,
                        'border-border-soft bg-surface/90 hover:-translate-y-1 hover:border-primary/20 hover:bg-surface-soft' => ! $isSelected,
                    ])
                >
                    <div class="flex items-start justify-between gap-4">
                        <div class="space-y-2">
                            <p class="font-label text-[10px] font-bold uppercase tracking-[0.24em] text-text-muted">
                                Nível {{ $difficultyTier->sort_order }}
                            </p>
                            <h3 class="font-headline text-2xl font-black uppercase tracking-[0.12em] text-text">
                                {{ $difficultyTier->name }}
                            </h3>
                        </div>

                        <span class="material-symbols-outlined text-xl {{ $isSelected ? 'text-primary' : 'text-text-muted' }}" aria-hidden="true">
                            {{ $isSelected ? 'check_circle' : 'radio_button_unchecked' }}
                        </span>
                    </div>

                    <div class="flex items-center gap-1">
                        @for ($starIndex = 1; $starIndex <= 3; $starIndex++)
                            <span
                                class="material-symbols-outlined text-lg {{ $starIndex <= $difficultyTier->star_count ? 'text-warning' : 'text-border-soft' }}"
                                aria-hidden="true"
                            >
                                star
                            </span>
                        @endfor
                    </div>

                    <p class="text-sm leading-6 text-text-muted">{{ $difficultyTier->description }}</p>

                    <div class="mt-auto grid gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl border border-border-soft/80 bg-surface-soft/70 px-4 py-3">
                            <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">XP base</p>
                            <p class="mt-1 font-headline text-xl font-black uppercase tracking-[0.08em] text-primary">
                                {{ number_format($difficultyTier->base_xp_reward, 0, ',', '.') }} XP
                            </p>
                        </div>

                        <div class="rounded-2xl border border-border-soft/80 bg-surface-soft/70 px-4 py-3">
                            <p class="font-label text-[10px] uppercase tracking-[0.22em] text-text-muted">Bônus vitória</p>
                            <p class="mt-1 font-headline text-xl font-black uppercase tracking-[0.08em] text-success">
                                +{{ number_format($difficultyTier->win_bonus_xp, 0, ',', '.') }} XP
                            </p>
                        </div>
                    </div>
                </button>
            @endforeach
        </div>
    </section>

    <div class="flex flex-col gap-4 rounded-[2rem] border border-border-soft bg-surface/90 p-5 shadow-[0_12px_32px_rgb(0_0_0_/_0.28)] sm:flex-row sm:items-center sm:justify-between">
        <div class="space-y-1">
            <p class="font-label text-[11px] uppercase tracking-[0.24em] text-text-muted">Resumo da preparação</p>
            <p class="text-sm text-text-muted">
                Escolhas confirmadas:
                <span class="font-semibold text-text">{{ count($this->selectedQuotationCardIds) }}/2 cotações</span>
                e
                <span class="font-semibold text-text">{{ $this->selectedDifficultyTierId ? '1/1 dificuldade' : '0/1 dificuldade' }}</span>.
            </p>
        </div>

        <x-button
            type="button"
            size="lg"
            icon="play_arrow"
            wire:click="startMatch"
            wire:loading.attr="disabled"
            wire:target="startMatch"
            :disabled="! $this->canStartMatch"
            data-start-match-button="true"
            data-can-start-match="{{ $this->canStartMatch ? 'true' : 'false' }}"
            aria-disabled="{{ $this->canStartMatch ? 'false' : 'true' }}"
        >
            Iniciar Partida
        </x-button>
    </div>
</div>
