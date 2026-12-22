<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LPPM — Lembaga Penelitian dan Pengabdian kepada Masyarakat')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi LPPM: informasi hibah penelitian dan pengabdian, berita, pengumuman, visi-misi, program studi, dan fasilitas riset.')">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $homeUrl = route('home');
    $isHome = request()->routeIs('home');
    $isGrants = request()->routeIs('grants.*');
    $isPosts = request()->routeIs('posts.*');
    $isAnnouncements = request()->routeIs('announcements.*');

    $desktopNavClass = function (bool $active): string {
        return 'font-label text-label-lg py-1 border-b-2 transition-colors duration-150 '
            .($active ? 'text-primary border-accent' : 'text-on-surface-variant border-transparent hover:text-primary');
    };
    $mobileNavClass = function (bool $active): string {
        return 'rounded-md px-3 py-2.5 font-label text-label-lg '
            .($active ? 'text-primary bg-primary-container' : 'text-on-surface hover:bg-surface-subtle');
    };
@endphp
<body
    class="bg-surface text-on-surface font-body antialiased min-h-screen flex flex-col"
    x-data="{
        mobileOpen: false,
        panduanOpen: false,
        toast: { visible: false, message: '' },
        toastTimer: null,
        showToast(message) {
            this.toast.message = message;
            this.toast.visible = true;
            window.clearTimeout(this.toastTimer);
            this.toastTimer = window.setTimeout(() => { this.toast.visible = false; }, 2800);
        }
    }"
    :class="{ 'overflow-hidden': mobileOpen || panduanOpen }"
    x-on:keydown.escape.window="panduanOpen = false; mobileOpen = false"
>
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-md focus:bg-primary focus:px-4 focus:py-2 focus:font-label focus:text-label-lg focus:text-on-primary">
        Langsung ke konten
    </a>

    <!-- Sticky Top Navigation Bar -->
    <header class="sticky top-0 z-40 border-b border-outline-variant bg-surface-card">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-xl">
            <div class="flex h-16 lg:h-20 items-center justify-between gap-gutter-md">
                <a href="{{ $homeUrl }}#beranda" class="flex items-center gap-3 shrink-0 rounded-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <div class="flex h-10 w-10 items-center justify-center rounded-md bg-primary text-on-primary shrink-0">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">account_balance</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-title text-title-md text-primary leading-none">LPPM</span>
                        <span class="font-label text-label-sm text-on-surface-variant hidden sm:inline">Penelitian &amp; Pengabdian</span>
                    </div>
                </a>

                <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-lg">
                    <a href="{{ $homeUrl }}#beranda" @if ($isHome) aria-current="page" @endif class="{{ $desktopNavClass($isHome) }}">Beranda</a>
                    <a href="{{ $homeUrl }}#hibah" @if ($isGrants) aria-current="page" @endif class="{{ $desktopNavClass($isGrants) }}">Hibah</a>
                    <a href="{{ route('posts.index') }}" @if ($isPosts) aria-current="page" @endif class="{{ $desktopNavClass($isPosts) }}">Berita</a>
                    <a href="{{ route('announcements.index') }}" @if ($isAnnouncements) aria-current="page" @endif class="{{ $desktopNavClass($isAnnouncements) }}">Pengumuman</a>
                    <a href="{{ $homeUrl }}#profil" class="font-label text-label-lg text-on-surface-variant hover:text-primary py-1 border-b-2 border-transparent transition-colors duration-150">Profil</a>
                    <a href="{{ $homeUrl }}#prodi" class="font-label text-label-lg text-on-surface-variant hover:text-primary py-1 border-b-2 border-transparent transition-colors duration-150">Prodi</a>
                    <a href="{{ $homeUrl }}#fasilitas" class="font-label text-label-lg text-on-surface-variant hover:text-primary py-1 border-b-2 border-transparent transition-colors duration-150">Fasilitas</a>
                </nav>

                <div class="flex items-center gap-gutter-sm">
                    <a href="{{ $homeUrl }}#hibah" class="hidden lg:inline-flex items-center justify-center gap-gutter-sm rounded-md bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        Portal Usulan
                    </a>

                    <button id="mobile-menu-open" type="button" aria-label="Buka menu navigasi" aria-controls="mobile-drawer" :aria-expanded="mobileOpen.toString()" x-on:click="mobileOpen = true" class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-md border border-outline-variant bg-surface-card text-primary transition-colors duration-150 hover:bg-surface-subtle focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">menu</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-drawer" x-show="mobileOpen" x-cloak class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi seluler">
        <div id="mobile-drawer-backdrop" x-on:click="mobileOpen = false" class="fixed inset-0 bg-primary/50"></div>
        <aside class="fixed inset-y-0 right-0 w-72 max-w-full bg-surface-card border-l border-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-lg overflow-y-auto">
            <div class="flex flex-col gap-gutter-lg">
                <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-md">
                    <span class="font-title text-title-md text-primary">Navigasi LPPM</span>
                    <button id="mobile-menu-close" type="button" aria-label="Tutup menu navigasi" x-on:click="mobileOpen = false" class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-outline-variant bg-surface-card text-primary hover:bg-surface-subtle">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">close</span>
                    </button>
                </div>
                <nav class="flex flex-col gap-gutter-xs" aria-label="Tautan seluler">
                    <a href="{{ $homeUrl }}#beranda" x-on:click="mobileOpen = false" class="mobile-nav-link {{ $mobileNavClass($isHome) }}">Beranda</a>
                    <a href="{{ $homeUrl }}#hibah" x-on:click="mobileOpen = false" class="mobile-nav-link {{ $mobileNavClass($isGrants) }}">Hibah</a>
                    <a href="{{ route('posts.index') }}" x-on:click="mobileOpen = false" class="mobile-nav-link {{ $mobileNavClass($isPosts) }}">Berita</a>
                    <a href="{{ route('announcements.index') }}" x-on:click="mobileOpen = false" class="mobile-nav-link {{ $mobileNavClass($isAnnouncements) }}">Pengumuman</a>
                    <a href="{{ $homeUrl }}#profil" x-on:click="mobileOpen = false" class="mobile-nav-link rounded-md px-3 py-2.5 font-label text-label-lg text-on-surface hover:bg-surface-subtle">Profil</a>
                    <a href="{{ $homeUrl }}#prodi" x-on:click="mobileOpen = false" class="mobile-nav-link rounded-md px-3 py-2.5 font-label text-label-lg text-on-surface hover:bg-surface-subtle">Prodi</a>
                    <a href="{{ $homeUrl }}#fasilitas" x-on:click="mobileOpen = false" class="mobile-nav-link rounded-md px-3 py-2.5 font-label text-label-lg text-on-surface hover:bg-surface-subtle">Fasilitas</a>
                </nav>
            </div>
            <div class="border-t border-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
                <a href="{{ $homeUrl }}#hibah" x-on:click="mobileOpen = false" class="mobile-nav-link inline-flex w-full items-center justify-center rounded-md bg-primary px-gutter-md py-3 font-label text-label-lg text-on-primary">
                    Jelajahi Hibah
                </a>
            </div>
        </aside>
    </div>

    <main id="konten-utama" class="flex-1">
        @yield('content')
    </main>

    <!-- Comprehensive Institutional Footer -->
    <footer class="bg-primary text-on-primary py-section-sm lg:py-section-lg border-t border-primary-hover">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-xl">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-gutter-xl pb-gutter-xl border-b border-primary-hover">
                <div class="md:col-span-2 lg:col-span-5 flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-md bg-primary-hover text-on-primary shrink-0">
                            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">account_balance</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-title text-title-md text-on-primary">LPPM Universitas</span>
                            <span class="font-label text-label-sm text-primary-container">Lembaga Penelitian dan Pengabdian kepada Masyarakat</span>
                        </div>
                    </div>
                    <p class="font-body text-body-md text-primary-container max-w-prose">
                        Gedung Riset Terpadu Lantai 2, Kampus Utama Jl. Pendidikan No. 45, Kota Akademik 55281, Indonesia.
                    </p>
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-body text-body-md text-on-primary tabular-nums">Telepon: (0274) 558-210</span>
                        <span class="font-body text-body-md text-on-primary break-words">Email: lppm@universitas.ac.id</span>
                        <span class="font-body text-body-md text-primary-container">Jam Layanan: Senin &ndash; Jumat, 08.00 &ndash; 16.00 WIB</span>
                    </div>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-gutter-md">
                    <h3 class="font-title text-title-md text-on-primary">Tautan Cepat</h3>
                    <ul class="flex flex-col gap-gutter-sm">
                        <li><a href="{{ $homeUrl }}#beranda" class="font-body text-body-md text-primary-container hover:text-on-primary">Beranda Portal</a></li>
                        <li><a href="{{ $homeUrl }}#hibah" class="font-body text-body-md text-primary-container hover:text-on-primary">Info Hibah 2027</a></li>
                        <li><a href="{{ route('posts.index') }}" class="font-body text-body-md text-primary-container hover:text-on-primary">Berita &amp; Publikasi</a></li>
                        <li><a href="{{ route('announcements.index') }}" class="font-body text-body-md text-primary-container hover:text-on-primary">Pengumuman Resmi</a></li>
                        <li><a href="{{ $homeUrl }}#profil" class="font-body text-body-md text-primary-container hover:text-on-primary">Visi &amp; Misi LPPM</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-4 flex flex-col gap-gutter-md">
                    <h3 class="font-title text-title-md text-on-primary">Layanan &amp; Sistem</h3>
                    <ul class="flex flex-col gap-gutter-sm">
                        <li><a href="{{ $homeUrl }}#hibah" class="font-body text-body-md text-primary-container hover:text-on-primary">Sistem Pengajuan Proposal (SIM-LPPM)</a></li>
                        <li><a href="{{ $homeUrl }}#prodi" class="font-body text-body-md text-primary-container hover:text-on-primary">Direktori Pusat Riset &amp; Prodi</a></li>
                        <li><a href="{{ $homeUrl }}#fasilitas" class="font-body text-body-md text-primary-container hover:text-on-primary">Pemesanan Laboratorium Terpadu</a></li>
                        <li><a href="{{ route('announcements.index') }}" class="font-body text-body-md text-primary-container hover:text-on-primary">Pengumuman &amp; Jadwal Seleksi</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-gutter-lg flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
                <p class="font-body text-body-md text-primary-container text-center sm:text-left">
                    &copy; {{ date('Y') }} LPPM Universitas. Seluruh hak cipta dilindungi undang-undang.
                </p>
                <span class="font-label text-label-sm text-primary-container">Tata Kelola Riset Akuntabel</span>
            </div>
        </div>
    </footer>

    <!-- Shared Toast Feedback -->
    <div id="action-toast" x-show="toast.visible" x-cloak role="status" aria-live="polite" class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-4 z-[70] max-w-md rounded-lg border border-outline-variant bg-primary px-gutter-md py-3 text-on-primary flex items-center gap-gutter-sm shadow-lg">
        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
        <span id="toast-message" x-text="toast.message" class="font-label text-label-lg break-words">Aksi berhasil diproses.</span>
    </div>
</body>
</html>
