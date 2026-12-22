<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin LPPM')</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $isDashboard = request()->routeIs('admin.dashboard');
    $isGrants = request()->routeIs('admin.grants.*');
    $adminNavClass = function (bool $active): string {
        return 'rounded-md px-3 py-2 font-label text-label-lg transition-colors duration-150 '
            .($active ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface-subtle hover:text-primary');
    };
@endphp
<body class="bg-surface text-on-surface font-body antialiased min-h-screen flex flex-col overflow-x-hidden">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-md focus:bg-primary focus:px-4 focus:py-2 focus:font-label focus:text-label-lg focus:text-on-primary">
        Langsung ke konten
    </a>

    <header class="sticky top-0 z-40 border-b border-outline-variant bg-surface-card">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-xl">
            <div class="flex min-h-16 items-center justify-between gap-gutter-sm py-2">
                <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-2.5 rounded-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-primary text-on-primary">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                    </span>
                    <span class="flex min-w-0 flex-col">
                        <span class="truncate font-title text-title-md leading-none text-primary">Admin LPPM</span>
                        <span class="hidden truncate font-label text-label-sm text-on-surface-variant sm:inline">Manajemen Skema Hibah</span>
                    </span>
                </a>

                <nav class="hidden items-center gap-gutter-xs md:flex" aria-label="Navigasi admin">
                    <a href="{{ route('admin.dashboard') }}" @if ($isDashboard) aria-current="page" @endif class="{{ $adminNavClass($isDashboard) }}">Dashboard</a>
                    <a href="{{ route('admin.grants.index') }}" @if ($isGrants) aria-current="page" @endif class="{{ $adminNavClass($isGrants) }}">Hibah</a>
                </nav>

                <div class="flex shrink-0 items-center gap-gutter-sm">
                    <a href="{{ route('home') }}" aria-label="Lihat Portal Publik" class="inline-flex shrink-0 items-center gap-gutter-xs rounded-md border border-outline-variant bg-surface-card px-2.5 py-2 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-surface-subtle focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                        <span class="hidden lg:inline">Lihat Portal Publik</span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                        @csrf
                        <button type="submit" aria-label="Keluar dari panel admin" class="inline-flex shrink-0 items-center gap-gutter-xs rounded-md border border-outline-variant bg-surface-card px-2.5 py-2 font-label text-label-lg text-error transition-colors duration-150 hover:bg-error-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-error">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>

            <nav class="flex items-center gap-gutter-xs border-t border-outline-variant py-1.5 md:hidden" aria-label="Navigasi admin seluler">
                <a href="{{ route('admin.dashboard') }}" @if ($isDashboard) aria-current="page" @endif class="{{ $adminNavClass($isDashboard) }} flex-1 text-center">Dashboard</a>
                <a href="{{ route('admin.grants.index') }}" @if ($isGrants) aria-current="page" @endif class="{{ $adminNavClass($isGrants) }} flex-1 text-center">Hibah</a>
            </nav>
        </div>
    </header>

    <main id="konten-utama" class="flex-1">
        <div class="mx-auto flex w-full max-w-7xl min-w-0 flex-col gap-gutter-lg px-gutter-md py-gutter-lg lg:px-gutter-xl lg:py-gutter-xl">
            @if (session('success') || session('status'))
                <div role="status" class="flex items-start gap-gutter-sm rounded-lg border border-success/30 bg-success-container px-gutter-md py-3 text-on-success-container">
                    <span class="material-symbols-outlined mt-0.5 shrink-0 text-title-md" aria-hidden="true">check_circle</span>
                    <p class="min-w-0 break-words font-label text-label-lg">{{ session('success') ?? session('status') }}</p>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="border-t border-outline-variant bg-surface-card py-gutter-md">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-gutter-xs px-gutter-md text-center sm:flex-row sm:text-left lg:px-gutter-xl">
            <p class="font-body text-body-md text-on-surface-variant">&copy; {{ date('Y') }} LPPM Universitas — Panel Admin</p>
            <p class="font-label text-label-sm text-on-surface-variant">Akses terbatas untuk administrator LPPM</p>
        </div>
    </footer>
</body>
</html>
