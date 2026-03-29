@props([
    'entries' => [],
])

<div class="space-y-3" data-testid="match-history-log">
    @forelse ($entries as $entry)
        <div class="rounded-[1.3rem] border border-border-soft bg-background/35 px-4 py-4">
            <div class="flex items-start gap-3">
                <div class="mt-1 flex size-9 shrink-0 items-center justify-center rounded-full {{ match ($entry['tone']) {
                    'success' => 'bg-success/12 text-success',
                    'warning' => 'bg-warning/12 text-warning',
                    'danger' => 'bg-danger/12 text-danger',
                    default => 'bg-primary/12 text-primary',
                } }}">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">{{ $entry['icon'] }}</span>
                </div>

                <div class="min-w-0 space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="text-sm font-semibold text-text">{{ $entry['title'] }}</p>
                        <span class="rounded-full border border-border-soft px-2 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted">
                            {{ $entry['participant'] }}
                        </span>
                    </div>

                    <p class="text-sm leading-6 text-text-muted">{{ $entry['description'] }}</p>
                </div>
            </div>
        </div>
    @empty
        <div class="rounded-[1.4rem] border border-dashed border-border-soft bg-background/25 px-4 py-8 text-center text-sm text-text-muted">
            Nenhuma ação registrada ainda nesta partida.
        </div>
    @endforelse
</div>
