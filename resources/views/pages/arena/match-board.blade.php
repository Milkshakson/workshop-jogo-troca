<div class="space-y-6">
    @if ($errors->has('match_action'))
        <x-alert variant="error" dismissible="false">
            {{ $errors->first('match_action') }}
        </x-alert>
    @endif

    @if ($this->lastPointsEarned)
        <x-alert variant="success" dismissible="false">
            Carta comprada com sucesso. Você marcou {{ $this->lastPointsEarned }} pontos.
        </x-alert>
    @endif

    <x-match.token-inventory
        :inventories="$this->playerTokenInventories"
        :total="$this->totalPlayerTokens"
        title="Seu inventário"
    />

    @if ($this->playerExceedsTokenLimit)
        <livewire:arena.excess-token-return :match-id="$this->match->id" :key="'excess-token-return-'.$this->match->id" />
    @endif

    <div class="grid gap-6 xl:grid-cols-[minmax(18rem,24rem)_minmax(0,1fr)]">
        <div class="space-y-6">
            <x-card class="rounded-[2rem]" hover="false">
                <x-slot:header>
                    <div class="space-y-2">
                        <p class="font-label text-[11px] uppercase tracking-[0.24em] text-primary">Resumo da partida</p>
                        <h2 class="font-headline text-xl font-black uppercase tracking-[0.16em] text-text">Partida #{{ $this->match->id }}</h2>
                    </div>
                </x-slot:header>

                <div class="space-y-3" data-testid="match-summary">
                    @foreach ($this->matchSummary as $summaryItem)
                        <div class="flex items-center justify-between rounded-[1.4rem] border border-border-soft bg-surface-soft/70 px-4 py-4">
                            <div class="flex items-center gap-3">
                                <span
                                    class="material-symbols-outlined text-lg {{ match ($summaryItem['tone']) {
                                        'success' => 'text-success',
                                        'warning' => 'text-warning',
                                        default => 'text-primary',
                                    } }}"
                                    aria-hidden="true"
                                >
                                    {{ $summaryItem['icon'] }}
                                </span>

                                <span class="text-sm font-medium text-text-muted">{{ $summaryItem['label'] }}</span>
                            </div>

                            <span class="font-headline text-2xl font-black uppercase tracking-[0.12em] text-text">
                                {{ str_pad((string) $summaryItem['value'], 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </x-card>

            <x-card class="rounded-[2rem]" hover="false">
                <x-slot:header>
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="font-label text-[11px] uppercase tracking-[0.24em] text-primary">Histórico recente</p>
                            <p class="mt-1 text-sm text-text-muted">Últimas ações registradas na partida.</p>
                        </div>

                        <span class="rounded-full border border-border-soft px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted">
                            {{ count($this->recentHistory) }} eventos
                        </span>
                    </div>
                </x-slot:header>

                <x-match.history-log :entries="$this->recentHistory" />
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card class="rounded-[2rem]" hover="false">
                <div class="grid gap-6 lg:grid-cols-[minmax(0,1.15fr)_minmax(18rem,0.85fr)]">
                    <div class="rounded-[1.8rem] border border-primary/20 bg-surface-soft/70 p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div class="space-y-2">
                                <p class="font-label text-[11px] uppercase tracking-[0.24em] text-primary">Objetivo atual</p>

                                @if ($this->objectiveCard)
                                    <div class="space-y-1">
                                        <h2 class="font-headline text-2xl font-black uppercase tracking-[0.14em] text-text">
                                            Carta #{{ $this->objectiveCard->card->number }}
                                        </h2>
                                        <p class="text-sm text-text-muted">
                                            Compartimento {{ $this->objectiveCard->compartment->position }} em foco estratégico.
                                        </p>
                                    </div>
                                @else
                                    <div class="space-y-1">
                                        <h2 class="font-headline text-2xl font-black uppercase tracking-[0.14em] text-text">
                                            Sem carta ativa
                                        </h2>
                                        <p class="text-sm text-text-muted">Todos os compartimentos desta rodada estão vazios.</p>
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center gap-1">
                                @for ($starIndex = 1; $starIndex <= 2; $starIndex++)
                                    <span
                                        class="material-symbols-outlined text-xl {{ $this->objectiveCard && $starIndex <= $this->objectiveCard->card->star_count ? 'text-warning' : 'text-border-soft' }}"
                                        aria-hidden="true"
                                    >
                                        star
                                    </span>
                                @endfor
                            </div>
                        </div>

                        @if ($this->objectiveCard)
                            <div class="mt-6 space-y-3">
                                @foreach ($this->objectiveProgress as $progressItem)
                                    <div class="rounded-[1.2rem] border border-border-soft bg-background/45 px-4 py-3">
                                        <div class="flex items-center justify-between gap-3">
                                            <div class="flex items-center gap-3">
                                                <x-token-dot :color="$progressItem['color']" size="md" />
                                                <span class="text-sm font-semibold text-text">{{ $progressItem['label'] }}</span>
                                            </div>

                                            <span class="font-headline text-sm font-black uppercase tracking-[0.12em] text-text">
                                                {{ $progressItem['owned'] }} / {{ $progressItem['required'] }}
                                            </span>
                                        </div>

                                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-surface">
                                            <div
                                                class="h-full rounded-full bg-primary shadow-[0_0_20px_rgb(151_169_255_/_0.35)]"
                                                style="width: {{ $progressItem['required'] > 0 ? ($progressItem['owned'] / $progressItem['required']) * 100 : 0 }}%;"
                                            ></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="space-y-4 rounded-[1.8rem] border border-border-soft bg-surface-soft/70 p-6">
                        <div class="space-y-2">
                            <p class="font-label text-[11px] uppercase tracking-[0.24em] text-primary">Área de ação</p>
                            <h3 class="font-headline text-xl font-black uppercase tracking-[0.16em] text-text">
                                {{ $this->isPlayerTurn ? 'É a vez do jogador' : 'É a vez da IA' }}
                            </h3>
                            <p class="text-sm text-text-muted">
                                Turno {{ $this->match->current_turn_number }} • {{ $this->match->has_acted_this_turn ? 'Ação principal já executada.' : 'Aguardando a próxima ação.' }}
                            </p>
                        </div>

                        <div class="rounded-[1.5rem] border border-border-soft bg-background/45 p-5">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-sm text-text-muted">Próximo participante</span>
                                <span class="rounded-full border border-border-soft px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-text">
                                    {{ $this->match->currentParticipantType?->slug === 'ai' ? 'IA' : 'Jogador' }}
                                </span>
                            </div>

                            <div
                                class="mt-4 hidden items-center gap-3 rounded-[1.2rem] border border-primary/20 bg-primary/10 px-4 py-4 text-sm text-primary"
                                wire:loading.flex
                                wire:target="endTurn"
                                data-testid="ai-thinking-state"
                            >
                                <span class="material-symbols-outlined animate-pulse text-lg" aria-hidden="true">hourglass_top</span>
                                <span>IA pensando...</span>
                            </div>

                            @if ($this->lastRollResult)
                                <div class="mt-5 rounded-[1.2rem] border border-primary/20 bg-primary/10 px-4 py-4" data-testid="dice-roll-result">
                                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-primary">Resultado do dado</p>
                                    <p class="mt-2 font-headline text-lg font-black uppercase tracking-[0.14em] text-text">
                                        {{ match ($this->lastRollResult) {
                                            'red' => 'Vermelha',
                                            'green' => 'Verde',
                                            'white' => 'Branca',
                                            'yellow' => 'Amarela',
                                            'blue' => 'Azul',
                                            default => 'Livre',
                                        } }}
                                    </p>
                                </div>
                            @endif

                            <x-button
                                type="button"
                                icon="casino"
                                class="mt-5 w-full"
                                wire:click="rollDice"
                                data-testid="roll-dice-button"
                                data-roll-dice-disabled="{{ $this->canRollDice ? '0' : '1' }}"
                                :disabled="! $this->canRollDice"
                            >
                                Lançar dado
                            </x-button>

                            <p class="mt-3 text-xs text-text-muted">
                                O botão fica disponível apenas durante o turno do jogador e antes da ação principal.
                            </p>

                            @if ($this->canEndTurn)
                                <x-button
                                    type="button"
                                    variant="secondary"
                                    icon="skip_next"
                                    class="mt-4 w-full"
                                    wire:click="endTurn"
                                    wire:loading.attr="disabled"
                                    wire:target="endTurn"
                                    data-testid="end-turn-button"
                                >
                                    Encerrar turno
                                </x-button>
                            @endif

                            @if ($this->isPlayerTurn && $this->match->has_acted_this_turn && ! $this->canEndTurn)
                                <div class="mt-4 rounded-[1.2rem] border border-warning/25 bg-warning/10 px-4 py-4 text-sm text-warning">
                                    Você precisa devolver as fichas excedentes antes de encerrar o turno.
                                </div>
                            @endif
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="rounded-[1.4rem] border border-border-soft bg-background/35 px-4 py-4" data-testid="player-score" data-score-value="{{ $this->match->player_score }}">
                                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-text-muted">Pontuação do jogador</p>
                                <p class="mt-2 font-headline text-2xl font-black uppercase tracking-[0.12em] text-text">{{ $this->match->player_score }}</p>
                            </div>

                            <div class="rounded-[1.4rem] border border-border-soft bg-background/35 px-4 py-4" data-testid="ai-score" data-score-value="{{ $this->match->ai_score }}">
                                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-text-muted">Pontuação da IA</p>
                                <p class="mt-2 font-headline text-2xl font-black uppercase tracking-[0.12em] text-text">{{ $this->match->ai_score }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card class="rounded-[2rem]" hover="false">
                <x-slot:header>
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="font-label text-[11px] uppercase tracking-[0.24em] text-primary">Compartimentos</p>
                            <p class="mt-1 text-sm text-text-muted">Quatro colunas com a carta virada para cima disponível em cada uma.</p>
                        </div>

                        <span class="rounded-full border border-border-soft px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted">
                            {{ $this->faceUpCompartments->count() }} áreas
                        </span>
                    </div>
                </x-slot:header>

                <div class="grid gap-4 md:grid-cols-2 2xl:grid-cols-4" data-testid="compartment-grid">
                    @foreach ($this->faceUpCompartments as $compartment)
                        <x-match.card-compartment
                            :compartment="$compartment"
                            :purchasable-card-ids="$this->purchasableCardIds"
                            wire:key="compartment-{{ $compartment->id }}"
                        />
                    @endforeach
                </div>
            </x-card>

            <x-card class="rounded-[2rem]" hover="false">
                <x-slot:header>
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="font-label text-[11px] uppercase tracking-[0.24em] text-primary">Cotações ativas</p>
                            <p class="mt-1 text-sm text-text-muted">Trocas habilitadas para esta partida.</p>
                        </div>

                        <span class="rounded-full border border-border-soft px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted">
                            {{ $this->match->quotationCards->count() }} cartas
                        </span>
                    </div>
                </x-slot:header>

                <div class="grid gap-4 xl:grid-cols-2">
                    @foreach ($this->match->quotationCards->sortBy('number') as $quotationCard)
                        <x-match.quotation-card
                            :quotation-card="$quotationCard"
                            :available-trade-directions="$this->availableTradeDirections"
                            :player-turn="$this->isPlayerTurn"
                            :player-acted="$this->match->has_acted_this_turn"
                        />
                    @endforeach
                </div>
            </x-card>
        </div>
    </div>

    <x-modal name="free-roll-color-modal" :open="$this->showFreeRollColorModal" closeable="false" max-width="max-w-lg">
        <x-slot:title>
            Escolha a cor da ficha
        </x-slot:title>

        <div class="space-y-4">
            <p class="text-sm text-text-muted">
                O dado caiu em livre. Selecione uma cor para receber 1 ficha.
            </p>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach (['red' => 'Vermelha', 'green' => 'Verde', 'white' => 'Branca', 'yellow' => 'Amarela', 'blue' => 'Azul'] as $colorSlug => $colorLabel)
                    <x-button
                        type="button"
                        variant="secondary"
                        class="w-full justify-start"
                        wire:click="chooseFreeRollColor('{{ $colorSlug }}')"
                        wire:key="free-roll-choice-{{ $colorSlug }}"
                    >
                        <span class="inline-flex items-center gap-3">
                            <x-token-dot :color="$colorSlug" size="sm" />
                            <span>{{ $colorLabel }}</span>
                        </span>
                    </x-button>
                @endforeach
            </div>
        </div>
    </x-modal>
</div>
