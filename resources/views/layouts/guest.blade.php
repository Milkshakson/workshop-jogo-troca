<!DOCTYPE html>
<html lang="pt-BR" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'TROCA' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@300;400;500;700&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen">
    <div class="fixed inset-0 overflow-hidden">
        <div class="absolute inset-0 bg-grid opacity-30"></div>
        <div class="absolute -left-24 top-0 h-72 w-72 rounded-full bg-primary/12 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 h-80 w-80 rounded-full bg-success/8 blur-3xl"></div>
    </div>

    <main class="relative flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">
        <div class="w-full max-w-xl">
            <div class="mb-8 text-center">
                <a href="/" class="inline-flex flex-col items-center gap-2">
                    <span class="font-headline text-4xl font-black uppercase tracking-[0.45em] text-primary text-glow sm:text-5xl">TROCA</span>
                    <span class="font-label text-[11px] uppercase tracking-[0.32em] text-text-muted">Terminal de Entrada</span>
                </a>
            </div>

            <div class="space-y-4">
                @session('success')
                    <x-alert variant="success">{{ $value }}</x-alert>
                @endsession

                @session('error')
                    <x-alert variant="error">{{ $value }}</x-alert>
                @endsession

                @session('warning')
                    <x-alert variant="warning">{{ $value }}</x-alert>
                @endsession

                @session('info')
                    <x-alert variant="info">{{ $value }}</x-alert>
                @endsession

                @if ($errors->any())
                    <x-alert variant="error">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-alert>
                @endif
            </div>

            <section class="panel relative mt-4 overflow-hidden rounded-[2rem] px-6 py-8 sm:px-8 sm:py-10">
                <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-primary/40 to-transparent"></div>
                {{ $slot }}
            </section>
        </div>
    </main>

    @livewireScripts
</body>
</html>
