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
<body class="min-h-screen overflow-hidden">
    <div class="fixed inset-0 overflow-hidden">
        <div class="absolute inset-0 bg-grid opacity-20"></div>
        <div class="absolute -left-20 top-0 h-80 w-80 rounded-full bg-primary/10 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-success/6 blur-3xl"></div>
    </div>

    <div class="relative flex min-h-screen">
        <div class="hidden lg:block">
            <x-sidebar :current="$sidebarCurrent ?? null" />
        </div>

        <div class="flex min-h-screen min-w-0 flex-1 flex-col">
            <x-topbar :title="$topbarTitle ?? ($title ?? 'Arena')" :subtitle="$topbarSubtitle ?? 'Operações táticas em andamento'" />

            <main class="min-h-0 flex-1 overflow-y-auto px-5 py-6 lg:px-8 lg:py-8">
                <div class="mx-auto flex w-full max-w-7xl flex-col gap-4">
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

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
