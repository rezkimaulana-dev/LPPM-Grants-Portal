<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak | LPPM</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen flex-col items-center justify-center gap-gutter-md bg-surface px-gutter-md py-gutter-xl text-center font-body text-on-surface">
    <span class="flex h-14 w-14 items-center justify-center rounded-xl bg-error-container text-on-error-container">
        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">lock</span>
    </span>
    <span class="font-label text-label-sm uppercase tracking-wider text-error">403 &bull; Akses Ditolak</span>
    <h1 class="max-w-lg font-headline text-headline-md text-primary">Halaman ini khusus untuk admin LPPM</h1>
    <p class="max-w-prose font-body text-body-md text-on-surface-variant">Akun Anda tidak memiliki izin untuk membuka panel administrasi.</p>
    <div class="flex flex-col gap-gutter-sm sm:flex-row">
        <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-gutter-xs rounded-md border border-outline-variant bg-surface-card px-gutter-md py-2.5 font-label text-label-lg text-primary hover:bg-surface-subtle">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Portal Publik</span>
        </a>
        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-gutter-xs rounded-md bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary hover:bg-primary-hover">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
            <span>Masuk sebagai Admin</span>
        </a>
    </div>
</body>
</html>
