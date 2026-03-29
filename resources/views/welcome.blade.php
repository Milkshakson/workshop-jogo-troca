<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'TROCA') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen overflow-x-hidden bg-background text-text">
        <div class="relative isolate">
            <div class="pointer-events-none absolute inset-0 bg-grid opacity-20"></div>
            <div class="pointer-events-none absolute left-0 top-0 h-96 w-96 rounded-full bg-primary/18 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-0 right-0 h-[26rem] w-[26rem] rounded-full bg-success/10 blur-3xl"></div>
            <div class="pointer-events-none absolute left-1/2 top-40 h-72 w-72 -translate-x-1/2 rounded-full bg-warning/10 blur-3xl"></div>

            <div class="relative mx-auto flex min-h-screen w-full max-w-7xl flex-col px-6 py-6 lg:px-10">
                <header class="flex items-center justify-between rounded-full border border-border-soft bg-surface/70 px-5 py-3 backdrop-blur-xl">
                    <div>
                        <p class="font-label text-xs uppercase tracking-[0.35em] text-primary">Clã Beer and Code</p>
                        <h1 class="font-headline text-xl font-bold tracking-[0.12em] text-text">TROCA</h1>
                    </div>

                    <div class="flex items-center gap-3">
                        @auth
                            <a
                                href="{{ route('arena') }}"
                                class="rounded-full bg-primary px-5 py-2 text-sm font-semibold text-primary-ink transition hover:bg-primary-strong"
                            >
                                Entrar na arena
                            </a>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="rounded-full border border-border-soft bg-surface-soft px-5 py-2 text-sm font-semibold text-text transition hover:border-border-strong hover:bg-surface-muted"
                            >
                                Login
                            </a>

                            <a
                                href="{{ route('register') }}"
                                class="rounded-full bg-primary px-5 py-2 text-sm font-semibold text-primary-ink transition hover:bg-primary-strong"
                            >
                                Criar conta
                            </a>
                        @endauth
                    </div>
                </header>

                <main class="flex flex-1 items-center py-10 lg:py-16">
                    <div class="grid w-full gap-8 lg:grid-cols-[1.15fr_0.85fr] lg:items-center">
                        <section class="space-y-8">
                            <div class="inline-flex items-center gap-3 rounded-full border border-border-soft bg-background-elevated/70 px-4 py-2 text-xs uppercase tracking-[0.32em] text-text-muted backdrop-blur-md">
                                <span class="h-2.5 w-2.5 rounded-full bg-success shadow-[0_0_18px_rgba(29,251,165,0.8)]"></span>
                                Neon noir strategy arena
                            </div>

                            <div class="space-y-5">
                                <p class="font-label text-sm uppercase tracking-[0.38em] text-primary">Token trading game</p>

                                <h2 class="max-w-4xl font-headline text-5xl font-bold leading-none text-text sm:text-6xl xl:text-7xl">
                                    Troque, role, pontue e vença a IA no limite da eficiência.
                                </h2>

                                <p class="max-w-2xl text-lg leading-8 text-text-muted sm:text-xl">
                                    TROCA transforma o jogo de mesa em uma arena digital onde cada turno exige escolha fria:
                                    ganhar recurso no dado ou desmontar sua reserva com a cotação certa para comprar a carta ideal.
                                </p>
                            </div>

                            <div class="flex flex-col gap-3 sm:flex-row">
                                @auth
                                    <a
                                        href="{{ route('arena') }}"
                                        class="rounded-full bg-linear-to-r from-primary to-primary-strong px-6 py-3 text-center text-sm font-semibold text-primary-ink shadow-[0_0_30px_rgba(151,169,255,0.35)] transition hover:scale-[1.01]"
                                    >
                                        Continuar partida
                                    </a>
                                @else
                                    <a
                                        href="{{ route('register') }}"
                                        class="rounded-full bg-linear-to-r from-primary to-primary-strong px-6 py-3 text-center text-sm font-semibold text-primary-ink shadow-[0_0_30px_rgba(151,169,255,0.35)] transition hover:scale-[1.01]"
                                    >
                                        Entrar na arena
                                    </a>

                                    <a
                                        href="{{ route('login') }}"
                                        class="rounded-full border border-border-soft bg-surface-soft px-6 py-3 text-center text-sm font-semibold text-text transition hover:border-border-strong hover:bg-surface-muted"
                                    >
                                        Já tenho conta
                                    </a>
                                @endauth
                            </div>

                            <div class="grid gap-4 md:grid-cols-3">
                                <article class="panel-muted rounded-4xl px-5 py-5">
                                    <p class="font-label text-xs uppercase tracking-[0.28em] text-text-soft">Loop</p>
                                    <h3 class="mt-3 font-headline text-xl font-semibold text-text">Dado ou cotação</h3>
                                    <p class="mt-2 text-sm leading-7 text-text-muted">
                                        Cada turno resume o jogo: rolar para expandir estoque ou negociar para fechar uma compra.
                                    </p>
                                </article>

                                <article class="panel-muted rounded-4xl px-5 py-5">
                                    <p class="font-label text-xs uppercase tracking-[0.28em] text-text-soft">Partida</p>
                                    <h3 class="mt-3 font-headline text-xl font-semibold text-text">1 jogador vs IA</h3>
                                    <p class="mt-2 text-sm leading-7 text-text-muted">
                                        A IA joga sob as mesmas regras, usando as duas cotações ativas e a mesma pressão de recursos.
                                    </p>
                                </article>

                                <article class="panel-muted rounded-4xl px-5 py-5">
                                    <p class="font-label text-xs uppercase tracking-[0.28em] text-text-soft">Meta</p>
                                    <h3 class="mt-3 font-headline text-xl font-semibold text-text">Pontuar melhor</h3>
                                    <p class="mt-2 text-sm leading-7 text-text-muted">
                                        Quanto menos fichas sobrando após a compra, maior o valor da carta. Eficiência decide a vitória.
                                    </p>
                                </article>
                            </div>
                        </section>

                        <section class="panel relative overflow-hidden rounded-[2rem] px-6 py-6 sm:px-8 sm:py-8">
                            <div class="absolute inset-x-8 top-0 h-px bg-linear-to-r from-transparent via-primary/50 to-transparent"></div>

                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-label text-xs uppercase tracking-[0.3em] text-text-soft">Arena preview</p>
                                    <h3 class="mt-2 font-headline text-2xl font-bold text-text">Converta fichas em vantagem.</h3>
                                </div>

                                <div class="rounded-full border border-border-soft bg-surface-soft px-3 py-1 text-xs uppercase tracking-[0.2em] text-success">
                                    Online
                                </div>
                            </div>

                            <div class="mt-8 space-y-5">
                                <div class="rounded-[1.75rem] bg-background/80 p-5 glow-ring">
                                    <div class="flex items-center justify-between gap-3">
                                        <div>
                                            <p class="font-label text-[11px] uppercase tracking-[0.28em] text-text-soft">Inventário</p>
                                            <p class="mt-2 text-sm text-text-muted">Fichas disponíveis para jogada e compra</p>
                                        </div>
                                        <span class="rounded-full border border-border-soft bg-surface px-3 py-1 text-xs font-semibold text-warning">
                                            Limite 10
                                        </span>
                                    </div>

                                    <div class="mt-5 flex flex-wrap gap-3">
                                        <div class="flex items-center gap-2 rounded-full bg-surface-soft px-3 py-2 text-sm">
                                            <span class="h-3 w-3 rounded-full bg-token-red token-glow-red"></span> 2
                                        </div>
                                        <div class="flex items-center gap-2 rounded-full bg-surface-soft px-3 py-2 text-sm">
                                            <span class="h-3 w-3 rounded-full bg-token-green token-glow-green"></span> 1
                                        </div>
                                        <div class="flex items-center gap-2 rounded-full bg-surface-soft px-3 py-2 text-sm">
                                            <span class="h-3 w-3 rounded-full bg-token-white token-glow-white"></span> 3
                                        </div>
                                        <div class="flex items-center gap-2 rounded-full bg-surface-soft px-3 py-2 text-sm">
                                            <span class="h-3 w-3 rounded-full bg-token-yellow token-glow-yellow"></span> 1
                                        </div>
                                        <div class="flex items-center gap-2 rounded-full bg-surface-soft px-3 py-2 text-sm">
                                            <span class="h-3 w-3 rounded-full bg-token-blue token-glow-blue"></span> 2
                                        </div>
                                    </div>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <article class="rounded-[1.75rem] bg-surface-soft p-5">
                                        <p class="font-label text-[11px] uppercase tracking-[0.28em] text-text-soft">Cotação ativa</p>
                                        <div class="mt-4 space-y-3 text-sm text-text-muted">
                                            <div class="flex items-center justify-between rounded-2xl bg-background/65 px-4 py-3">
                                                <span>1 vermelha</span>
                                                <span class="text-text">= 1 azul + 1 verde</span>
                                            </div>
                                            <div class="flex items-center justify-between rounded-2xl bg-background/65 px-4 py-3">
                                                <span>2 brancas</span>
                                                <span class="text-text">= 1 amarela</span>
                                            </div>
                                        </div>
                                    </article>

                                    <article class="rounded-[1.75rem] bg-surface-soft p-5">
                                        <p class="font-label text-[11px] uppercase tracking-[0.28em] text-text-soft">Objetivo do turno</p>
                                        <div class="mt-4 rounded-2xl bg-background/65 p-4">
                                            <p class="text-sm text-text-muted">Comprar uma carta com eficiência máxima.</p>
                                            <div class="mt-4 flex flex-wrap gap-2">
                                                <span class="h-4 w-4 rounded-full bg-token-red token-glow-red"></span>
                                                <span class="h-4 w-4 rounded-full bg-token-blue token-glow-blue"></span>
                                                <span class="h-4 w-4 rounded-full bg-token-yellow token-glow-yellow"></span>
                                                <span class="h-4 w-4 rounded-full bg-token-white token-glow-white"></span>
                                                <span class="h-4 w-4 rounded-full bg-token-green token-glow-green"></span>
                                            </div>
                                            <p class="mt-4 text-xs uppercase tracking-[0.26em] text-warning">1 estrela em jogo</p>
                                        </div>
                                    </article>
                                </div>

                                <div class="rounded-[1.75rem] bg-linear-to-r from-primary-deep/25 via-primary/12 to-success/10 p-5">
                                    <p class="font-label text-[11px] uppercase tracking-[0.28em] text-text-soft">Fluxo da partida</p>
                                    <ol class="mt-4 space-y-3 text-sm text-text-muted">
                                        <li class="flex items-center gap-3">
                                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary text-xs font-bold text-primary-ink">1</span>
                                            Escolha 2 cartas de cotação e o nível de dificuldade.
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary text-xs font-bold text-primary-ink">2</span>
                                            Role o dado ou negocie recursos para alcançar a carta certa.
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary text-xs font-bold text-primary-ink">3</span>
                                            Compre com o menor saldo possível para maximizar sua pontuação.
                                        </li>
                                    </ol>
                                </div>
                            </div>
                        </section>
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
