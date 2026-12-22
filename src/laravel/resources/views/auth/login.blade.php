<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — LPPM</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface font-body text-on-surface antialiased overflow-x-hidden">
    <main class="mx-auto flex min-h-screen w-full max-w-md flex-col justify-center gap-gutter-lg px-gutter-md py-gutter-xl">
        <div class="flex flex-col items-center gap-gutter-sm text-center">
            <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary text-on-primary">
                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">admin_panel_settings</span>
            </span>
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm uppercase tracking-wider text-accent-text">LPPM Universitas</span>
                <h1 class="font-headline text-headline-md text-primary">Masuk Admin LPPM</h1>
                <p class="font-body text-body-md text-on-surface-variant">Gunakan akun administrator untuk mengelola skema hibah.</p>
            </div>
        </div>

        @if (session('status'))
            <div role="status" class="flex items-start gap-gutter-sm rounded-lg border border-success/30 bg-success-container px-gutter-md py-3 text-on-success-container">
                <span class="material-symbols-outlined mt-0.5 shrink-0 text-title-md" aria-hidden="true">check_circle</span>
                <p class="min-w-0 break-words font-label text-label-lg">{{ session('status') }}</p>
            </div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST" class="flex flex-col gap-gutter-md rounded-xl border border-outline-variant bg-surface-card p-gutter-lg">
            @csrf

            <div class="flex flex-col gap-gutter-xs">
                <label for="email" class="font-label text-label-sm text-on-surface-variant">Email Admin</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@lppm.local" class="w-full min-w-0 rounded-md border border-outline-variant bg-surface px-3 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent @error('email') border-error @enderror">
                @error('email')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="password" class="font-label text-label-sm text-on-surface-variant">Kata Sandi</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="w-full min-w-0 rounded-md border border-outline-variant bg-surface px-3 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent @error('password') border-error @enderror">
                @error('password')
                    <p class="font-body text-body-md text-error">{{ $message }}</p>
                @enderror
            </div>

            <label for="remember" class="inline-flex items-center gap-gutter-sm font-body text-body-md text-on-surface-variant">
                <input id="remember" name="remember" type="checkbox" value="1" class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-accent">
                <span>Ingat sesi saya</span>
            </label>

            <button type="submit" class="inline-flex w-full items-center justify-center gap-gutter-sm rounded-md bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                <span>Masuk</span>
            </button>
        </form>

        <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-gutter-xs self-center rounded-md font-label text-label-lg text-accent-text hover:underline">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Portal Publik</span>
        </a>
    </main>
</body>
</html>
