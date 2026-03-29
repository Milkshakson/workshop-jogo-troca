<x-card class="rounded-[2rem] border-danger/20" hover="false">
    <x-slot:header>
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-2">
                <p class="font-label text-[11px] uppercase tracking-[0.24em] text-danger">Limite excedido</p>
                <h2 class="font-headline text-2xl font-black uppercase tracking-[0.14em] text-text">Devolução de fichas</h2>
                <p class="text-sm text-text-muted">
                    Arraste as fichas excedentes para a zona de devolução até voltar ao limite de 10.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <span class="rounded-full border border-danger/30 bg-danger/10 px-4 py-2 text-[11px] font-bold uppercase tracking-[0.18em] text-danger">
                    {{ $this->totalTokens }} no total
                </span>
                <span class="rounded-full border border-warning/30 bg-warning/10 px-4 py-2 text-[11px] font-bold uppercase tracking-[0.18em] text-warning">
                    {{ $this->tokensToReturn }} para devolver
                </span>
            </div>
        </div>
    </x-slot:header>

    @if ($this->tokensToReturn === 0)
        <div class="rounded-[1.5rem] border border-success/25 bg-success/10 px-4 py-4 text-sm text-success">
            O inventário já está dentro do limite permitido.
        </div>
    @else
        <div class="grid gap-4 xl:grid-cols-2">
            <div class="rounded-[1.6rem] border border-border-soft bg-surface-soft/70 p-4">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-label text-[10px] uppercase tracking-[0.22em] text-primary">Inventário atual</p>
                        <p class="mt-1 text-sm text-text-muted">Fichas disponíveis para manter ou arrastar.</p>
                    </div>

                    <span class="rounded-full border border-border-soft px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted">
                        {{ $this->availableTokens->count() }} fichas
                    </span>
                </div>

                <ul
                    class="grid min-h-44 gap-3 sm:grid-cols-2"
                    wire:sort="sortToken"
                    wire:sort:group="excess-token-return"
                    wire:sort:group-id="available"
                >
                    @foreach ($this->availableTokens as $token)
                        <li
                            class="flex items-center gap-3 rounded-[1.2rem] border border-border-soft bg-background/45 px-4 py-3"
                            wire:key="available-{{ $token['id'] }}"
                            wire:sort:item="{{ $token['id'] }}"
                        >
                            <span class="material-symbols-outlined text-base text-text-muted" wire:sort:handle aria-hidden="true">drag_indicator</span>
                            <x-token-dot :color="$token['color']" size="md" />
                            <span class="text-sm font-semibold text-text">{{ $token['label'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="rounded-[1.6rem] border border-danger/20 bg-danger/5 p-4">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-label text-[10px] uppercase tracking-[0.22em] text-danger">Zona de devolução</p>
                        <p class="mt-1 text-sm text-text-muted">Arraste para cá as fichas que devem sair do seu inventário.</p>
                    </div>

                    <span class="rounded-full border border-danger/30 bg-danger/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-danger">
                        {{ $this->returnTokens->count() }} selecionadas
                    </span>
                </div>

                <ul
                    class="grid min-h-44 gap-3 sm:grid-cols-2"
                    wire:sort="sortToken"
                    wire:sort:group="excess-token-return"
                    wire:sort:group-id="return"
                >
                    @foreach ($this->returnTokens as $token)
                        <li
                            class="flex items-center gap-3 rounded-[1.2rem] border border-danger/20 bg-background/55 px-4 py-3"
                            wire:key="return-{{ $token['id'] }}"
                            wire:sort:item="{{ $token['id'] }}"
                        >
                            <span class="material-symbols-outlined text-base text-danger" wire:sort:handle aria-hidden="true">drag_indicator</span>
                            <x-token-dot :color="$token['color']" size="md" />
                            <span class="text-sm font-semibold text-text">{{ $token['label'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        @error('return')
            <div class="mt-4 rounded-[1.4rem] border border-danger/25 bg-danger/10 px-4 py-4 text-sm text-danger">
                {{ $message }}
            </div>
        @enderror

        <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
            <p class="text-sm text-text-muted">
                Restarão {{ $this->totalTokens - $this->returnTokens->count() }} fichas após a confirmação.
            </p>

            <x-button
                type="button"
                variant="danger"
                wire:click="confirmReturn"
                :disabled="$this->returnTokens->count() !== $this->tokensToReturn"
            >
                Confirmar devolução
            </x-button>
        </div>
    @endif
</x-card>
