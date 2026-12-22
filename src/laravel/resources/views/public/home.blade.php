@extends('layouts.public')

@section('title', 'LPPM — Lembaga Penelitian dan Pengabdian kepada Masyarakat')

@php
    $programIcons = [
        'TI' => 'memory',
        'TE' => 'bolt',
        'AG' => 'eco',
        'MJ' => 'trending_up',
    ];
@endphp

@section('content')
    <!-- Hero Section -->
    <section id="beranda" class="border-b border-outline-variant bg-surface-card py-section-sm lg:py-section-lg">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-7 flex flex-col items-start gap-gutter-lg min-w-0">
                    <div class="inline-flex max-w-full items-center gap-gutter-sm rounded-2xl sm:rounded-full border border-outline-variant bg-accent-container px-3.5 py-1.5 text-on-accent-container">
                        <span class="material-symbols-outlined text-title-md text-accent-text" aria-hidden="true">campaign</span>
                        <span class="font-label text-label-sm leading-snug">Penerimaan Proposal Hibah Tahun Anggaran 2027 Dibuka</span>
                    </div>

                    <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-primary text-balance break-words">
                        Mendorong Riset Berdampak dan Pengabdian Berkelanjutan
                    </h1>

                    <p class="font-body text-body-lg text-on-surface-variant max-w-prose text-pretty">
                        Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) mengoordinasikan pendanaan hibah kompetitif, kolaborasi industri, serta hilirisasi inovasi untuk menjawab tantangan pembangunan nasional.
                    </p>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-md w-full sm:w-auto">
                        <a href="#hibah" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm rounded-md bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                            <span>Jelajahi Hibah</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>

                        <button id="open-panduan-btn" type="button" x-on:click="panduanOpen = true" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm rounded-md border border-outline-variant bg-surface-card px-gutter-lg py-3 text-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
                            <span class="font-label text-label-lg">Panduan Pengajuan</span>
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-5 min-w-0">
                    <div class="rounded-lg border border-outline-variant bg-surface p-gutter-lg flex flex-col gap-gutter-md">
                        <div class="flex items-center justify-between gap-gutter-sm border-b border-outline-variant pb-gutter-md">
                            <span class="font-title text-title-md text-primary">Kalender Seleksi Hibah 2027</span>
                            <span class="font-mono text-mono-sm text-accent-text shrink-0">BATCH-2027/I</span>
                        </div>
                        <div class="flex flex-col gap-gutter-md">
                            <div class="flex items-start justify-between gap-gutter-md">
                                <div class="flex flex-col min-w-0">
                                    <span class="font-label text-label-lg text-primary">Pengunggahan Proposal</span>
                                    <span class="font-body text-body-md text-on-surface-variant">Sistem Informasi Riset &amp; Abdimas</span>
                                </div>
                                <span class="shrink-0 rounded-full bg-success-container px-3 py-1 font-label text-label-sm text-on-success-container tabular-nums">15 Jan – 28 Feb</span>
                            </div>
                            <div class="flex items-start justify-between gap-gutter-md border-t border-outline-variant pt-gutter-md">
                                <div class="flex flex-col min-w-0">
                                    <span class="font-label text-label-lg text-primary">Evaluasi Desk &amp; Presentasi</span>
                                    <span class="font-body text-body-md text-on-surface-variant">Panel Reviewer Nasional</span>
                                </div>
                                <span class="shrink-0 rounded-full bg-primary-container px-3 py-1 font-label text-label-sm text-on-primary-container tabular-nums">03 – 20 Mar</span>
                            </div>
                            <div class="flex items-start justify-between gap-gutter-md border-t border-outline-variant pt-gutter-md">
                                <div class="flex flex-col min-w-0">
                                    <span class="font-label text-label-lg text-primary">Penetapan &amp; Kontrak Dana</span>
                                    <span class="font-body text-body-md text-on-surface-variant">Pencairan Termin Pertama (70%)</span>
                                </div>
                                <span class="shrink-0 rounded-full bg-surface-subtle px-3 py-1 font-label text-label-sm text-on-surface-variant tabular-nums">02 Apr 2027</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sambutan Ketua LPPM Card -->
    <section class="py-section-sm lg:py-section-lg">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-xl">
            <article class="rounded-xl border border-outline-variant bg-surface-card p-gutter-lg lg:p-gutter-xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
                    <div class="lg:col-span-4 flex justify-center lg:justify-start">
                        <div class="w-full max-w-xs overflow-hidden rounded-lg border border-outline-variant bg-surface-subtle aspect-[3/4]">
                            <img src="{{ asset('images/ketua-lppm.jpg') }}" width="700" height="938" alt="Potret Prof. Dr. Ir. Hendrawan Kusuma, M.T., Ketua LPPM" class="h-full w-full object-cover">
                        </div>
                    </div>

                    <div class="lg:col-span-8 flex flex-col gap-gutter-lg min-w-0">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-accent-text uppercase tracking-wider">Sambutan Ketua LPPM</span>
                            <h2 class="font-headline text-headline-md text-primary">
                                Menjembatani Keunggulan Akademik dan Kemaslahatan Masyarakat
                            </h2>
                        </div>

                        <blockquote class="border-l-2 border-accent pl-gutter-md lg:pl-gutter-lg">
                            <p class="font-body text-body-lg text-on-surface text-pretty">
                                &ldquo;Setiap riset yang lahir dari ruang laboratorium harus memiliki arah yang jelas menuju kemandirian teknologi dan peningkatan kesejahteraan masyarakat. Melalui tata kelola hibah yang transparan, kami mengundang seluruh dosen dan peneliti untuk berkolaborasi lintas disiplin.&rdquo;
                            </p>
                        </blockquote>

                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-title text-title-md text-primary">Prof. Dr. Ir. Hendrawan Kusuma, M.T.</span>
                            <span class="font-body text-body-md text-on-surface-variant">Ketua Lembaga Penelitian dan Pengabdian kepada Masyarakat</span>
                        </div>

                        <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
                            <div class="inline-flex max-w-full items-center gap-gutter-sm rounded-full border border-outline-variant bg-surface px-gutter-md py-2">
                                <span class="material-symbols-outlined text-title-md text-accent-text" aria-hidden="true">science</span>
                                <span class="font-label text-label-lg text-primary tabular-nums">142 Riset Aktif</span>
                            </div>
                            <div class="inline-flex max-w-full items-center gap-gutter-sm rounded-full border border-outline-variant bg-surface px-gutter-md py-2">
                                <span class="material-symbols-outlined text-title-md text-accent-text" aria-hidden="true">payments</span>
                                <span class="font-label text-label-lg text-primary tabular-nums">Rp 18,5 M Dana Hibah</span>
                            </div>
                            <div class="inline-flex max-w-full items-center gap-gutter-sm rounded-full border border-outline-variant bg-surface px-gutter-md py-2">
                                <span class="material-symbols-outlined text-title-md text-accent-text" aria-hidden="true">handshake</span>
                                <span class="font-label text-label-lg text-primary tabular-nums">68 Mitra Industri &amp; Desa</span>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </section>

    <!-- Info Hibah Penelitian & Pengabdian Section -->
    <section id="hibah" class="border-y border-outline-variant bg-surface-card py-section-sm lg:py-section-lg">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-xl">
            <div x-data="grantFilter({ grants: @js($grantFilterData) })" class="flex flex-col gap-gutter-lg">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs min-w-0">
                        <span class="font-label text-label-sm text-accent-text">Pendanaan Kompetitif</span>
                        <h2 class="font-headline text-headline-lg text-primary">
                            Info Hibah Penelitian &amp; Pengabdian
                        </h2>
                        <p class="font-body text-body-md text-on-surface-variant max-w-prose">
                            Pilih skema pendanaan sesuai fokus riset, pengabdian masyarakat, atau kolaborasi mitra strategis.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-gutter-sm shrink-0">
                        <span id="grant-count-label" aria-live="polite" class="font-label text-label-lg text-on-surface-variant tabular-nums" x-text="'Menampilkan ' + filteredCount + ' dari ' + totalCount + ' skema'">Menampilkan {{ $grants->count() }} dari {{ $grants->count() }} skema</span>
                        <button type="button" data-reset-grants x-show="scheme !== 'all' || funding !== 'all' || status !== 'all' || period !== 'all' || query.trim() !== ''" x-cloak x-on:click="resetFilters()" class="inline-flex items-center gap-1.5 rounded-md border border-outline-variant bg-surface px-3 py-1.5 font-label text-label-sm text-on-surface-variant hover:border-primary hover:text-primary">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">restart_alt</span>
                            Reset
                        </button>
                    </div>
                </div>

                <!-- Filters & Search Controls -->
                <div class="rounded-lg border border-outline-variant bg-surface p-gutter-md flex flex-col gap-gutter-md">
                    <div class="flex flex-col gap-gutter-sm">
                        <span class="font-label text-label-sm text-on-surface-variant">Jenis Hibah</span>
                        <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter jenis hibah">
                            @foreach (['all' => 'Semua', 'penelitian' => 'Penelitian', 'pengabdian' => 'Pengabdian', 'kolaborasi' => 'Kolaborasi'] as $value => $label)
                                <button type="button" data-scheme="{{ $value }}" x-on:click="scheme = @js($value)" :aria-pressed="(scheme === @js($value)).toString()" :class="scheme === @js($value) ? 'border-primary bg-primary text-on-primary' : 'border-outline-variant bg-surface-card text-on-surface-variant hover:border-primary hover:text-primary'" class="filter-chip shrink-0 inline-flex items-center rounded-full border px-gutter-md py-1.5 font-label text-label-lg transition-colors duration-150">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-gutter-sm items-end">
                        <div class="lg:col-span-3 min-w-0">
                            <label class="mb-1 block font-label text-label-sm text-on-surface-variant" for="grant-funding-select">Sumber Dana</label>
                            <select id="grant-funding-select" x-model="funding" class="w-full min-w-0 rounded-md border border-outline-variant bg-surface-card px-3 py-2 font-label text-label-lg text-on-surface focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent">
                                <option value="all">Semua sumber dana</option>
                                <option value="internal">Internal LPPM</option>
                                <option value="kemdiktisaintek">Kemdiktisaintek</option>
                                <option value="mitra">Mitra Industri</option>
                            </select>
                        </div>

                        <div class="lg:col-span-2 min-w-0">
                            <label class="mb-1 block font-label text-label-sm text-on-surface-variant" for="grant-status-select">Status</label>
                            <select id="grant-status-select" x-model="status" class="w-full min-w-0 rounded-md border border-outline-variant bg-surface-card px-3 py-2 font-label text-label-lg text-on-surface focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent">
                                <option value="all">Semua status</option>
                                <option value="open">Buka</option>
                                <option value="review">Review</option>
                                <option value="closed">Tutup</option>
                            </select>
                        </div>

                        <div class="lg:col-span-2 min-w-0">
                            <label class="mb-1 block font-label text-label-sm text-on-surface-variant" for="grant-period-select">Periode</label>
                            <select id="grant-period-select" x-model="period" class="w-full min-w-0 rounded-md border border-outline-variant bg-surface-card px-3 py-2 font-label text-label-lg text-on-surface focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent">
                                <option value="all">Semua periode</option>
                                @foreach ($periods as $year)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2 lg:col-span-5 min-w-0">
                            <label class="mb-1 block font-label text-label-sm text-on-surface-variant" for="grant-search">Pencarian</label>
                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                                <input id="grant-search" type="search" x-model="query" x-ref="searchInput" placeholder="Cari judul, kode, atau kata kunci..." class="w-full min-w-0 rounded-md border border-outline-variant bg-surface-card pl-10 pr-3 py-2 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grant Cards Grid -->
                <div id="grants-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @forelse ($grants as $grant)
                        @php
                            $schemeClass = $grant->scheme_type === 'pengabdian'
                                ? 'bg-accent-container text-on-accent-container'
                                : 'bg-primary-container text-on-primary-container';
                            $statusClass = match ($grant->status) {
                                'open' => 'bg-success-container text-on-success-container',
                                'review' => 'bg-warning-container text-on-warning-container',
                                default => 'bg-surface-subtle text-on-surface-variant',
                            };
                            $cardSummary = $grant->card_summary ?: \Illuminate\Support\Str::limit($grant->summary, 130);
                            $periodYear = $grant->periodYear() ?? '-';
                            $detailUrl = route('grants.show', $grant->slug);
                        @endphp
                        <article class="grant-card h-full rounded-lg border border-outline-variant bg-surface-card p-gutter-md lg:p-gutter-lg flex flex-col justify-between gap-gutter-md transition-colors duration-150 hover:border-accent" data-scheme="{{ $grant->scheme_type }}" data-funding="{{ $grant->funding_source }}" data-status="{{ $grant->status }}" data-period="{{ $periodYear }}" x-show="isVisible(@js($grant->slug))">
                            <div class="flex flex-col gap-gutter-sm">
                                <header class="flex flex-col gap-gutter-sm">
                                    <div class="flex items-center justify-between gap-gutter-sm flex-wrap">
                                        <span class="shrink-0 inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $schemeClass }}">{{ $grant->schemeLabel() }}</span>
                                        <span class="shrink-0 inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $statusClass }}">{{ $grant->statusLabel() }}</span>
                                    </div>
                                    <h3 class="font-title text-title-md text-primary break-words">{{ $grant->title }}</h3>
                                </header>
                                <p class="font-body text-body-md text-on-surface-variant">{{ $cardSummary }}</p>
                                <div class="flex flex-wrap items-center gap-x-gutter-md gap-y-gutter-xs font-label text-label-sm text-on-surface-variant">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-title-md text-accent-text" aria-hidden="true">account_balance_wallet</span>
                                        {{ $grant->fundingLabel() }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-title-md text-accent-text" aria-hidden="true">calendar_month</span>
                                        Periode {{ $periodYear }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex flex-col gap-gutter-sm">
                                <div class="grid grid-cols-2 gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
                                    <div class="min-w-0">
                                        <span class="block font-label text-label-sm text-on-surface-variant">Plafon Dana</span>
                                        <span class="font-label text-label-lg text-primary tabular-nums break-words">{{ \App\Support\Format::rupiah($grant->budget_max) }}</span>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="block font-label text-label-sm text-on-surface-variant">Batas Akhir</span>
                                        <span class="font-label text-label-lg text-primary tabular-nums break-words">{{ \App\Support\Format::tanggal($grant->close_date) }}</span>
                                    </div>
                                </div>
                                @if ($grant->isOpen() || $grant->status === 'review')
                                    <a href="{{ $detailUrl }}" class="w-full inline-flex items-center justify-center gap-gutter-sm rounded-md bg-primary px-gutter-md py-2 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                                        Lihat Detail
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                    </a>
                                @else
                                    <a href="{{ $detailUrl }}" class="w-full inline-flex items-center justify-center gap-gutter-sm rounded-md border border-outline-variant bg-surface-card px-gutter-md py-2 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                                        Lihat Detail
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                    </a>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p class="font-body text-body-md text-on-surface-variant">Belum ada skema hibah yang tersedia.</p>
                    @endforelse
                </div>

                <!-- Empty State -->
                <div id="grants-empty" x-show="filteredCount === 0" x-cloak role="status" class="rounded-lg border border-outline-variant bg-surface p-gutter-xl text-center flex flex-col items-center gap-gutter-md">
                    <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">search_off</span>
                    <p class="font-body text-body-lg text-on-surface">Tidak ada skema hibah yang sesuai dengan filter Anda.</p>
                    <button id="reset-grant-filters" type="button" x-on:click="resetFilters()" class="inline-flex items-center gap-gutter-xs rounded-md bg-primary px-gutter-md py-2 font-label text-label-lg text-on-primary hover:bg-primary-hover">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">restart_alt</span>
                        Reset Filter
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita & Pengumuman Split Section -->
    <section class="py-section-sm lg:py-section-lg">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div id="berita" class="lg:col-span-7 flex flex-col gap-gutter-lg min-w-0">
                    <div class="flex items-end justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <span class="font-label text-label-sm text-accent-text">Kabar Akademik</span>
                            <h2 class="font-headline text-headline-md text-primary">Berita Terbaru</h2>
                        </div>
                        <a href="{{ route('posts.index') }}" class="font-label text-label-lg text-accent-text hover:underline shrink-0">Semua Berita</a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-lg items-stretch">
                        @forelse ($posts->take(2) as $post)
                            <a href="{{ route('posts.show', $post->slug) }}" class="h-full rounded-lg border border-outline-variant bg-surface-card overflow-hidden flex flex-col transition-colors duration-150 hover:border-accent">
                                <div class="aspect-video w-full overflow-hidden bg-surface-subtle">
                                    @if ($post->cover_image)
                                        <img src="{{ asset($post->cover_image) }}" width="960" height="536" loading="lazy" alt="{{ $post->title }}" class="h-full w-full object-cover">
                                    @endif
                                </div>
                                <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-x-gutter-sm gap-y-1">
                                        <span class="font-label text-label-sm text-accent-text tabular-nums">{{ \App\Support\Format::tanggal($post->published_at) }}</span>
                                        @if ($post->category)
                                            <span class="inline-flex items-center rounded-full bg-surface-subtle px-2 py-0.5 font-label text-label-sm text-on-surface-variant">{{ $post->category }}</span>
                                        @endif
                                    </div>
                                    <h3 class="font-title text-title-md text-primary break-words">{{ $post->title }}</h3>
                                    <p class="font-body text-body-md text-on-surface-variant">{{ $post->excerpt }}</p>
                                </div>
                            </a>
                        @empty
                            <p class="font-body text-body-md text-on-surface-variant">Belum ada berita terbaru.</p>
                        @endforelse
                    </div>
                </div>

                <div id="pengumuman" class="lg:col-span-5 flex flex-col gap-gutter-lg min-w-0">
                    <div class="flex items-end justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <span class="font-label text-label-sm text-accent-text">Informasi Resmi</span>
                            <h2 class="font-headline text-headline-md text-primary">Pengumuman Penting</h2>
                        </div>
                        <a href="{{ route('announcements.index') }}" class="font-label text-label-lg text-accent-text hover:underline shrink-0">Arsip</a>
                    </div>

                    <div class="rounded-lg border border-outline-variant bg-surface-card divide-y divide-outline-variant">
                        @forelse ($announcements->take(4) as $announcement)
                            <a href="{{ route('announcements.show', $announcement->id) }}" class="flex flex-col gap-gutter-xs p-gutter-md transition-colors duration-150 hover:bg-surface">
                                <div class="flex flex-wrap items-center justify-between gap-x-gutter-sm gap-y-1">
                                    <span class="font-mono text-mono-sm text-accent-text break-all">{{ $announcement->number ?: 'PENGUMUMAN' }}</span>
                                    <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ \App\Support\Format::tanggal($announcement->published_at) }}</span>
                                </div>
                                <div class="flex flex-wrap items-center gap-gutter-sm">
                                    <h3 class="font-title text-title-md text-primary break-words">{{ $announcement->title }}</h3>
                                    @if ($announcement->is_pinned)
                                        <span class="shrink-0 inline-flex items-center rounded-full bg-accent-container px-2 py-0.5 font-label text-label-sm text-on-accent-container">Penting</span>
                                    @endif
                                </div>
                                <p class="font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($announcement->body, 120) }}</p>
                            </a>
                        @empty
                            <p class="p-gutter-md font-body text-body-md text-on-surface-variant">Belum ada pengumuman.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi Section -->
    <section id="profil" class="border-t border-outline-variant bg-surface-card py-section-sm lg:py-section-lg">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-xl flex flex-col gap-gutter-xl">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-accent-text">Profil Kelembagaan</span>
                <h2 class="font-headline text-headline-lg text-primary">Visi &amp; Misi LPPM</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
                <div class="lg:col-span-5 rounded-lg bg-primary p-gutter-lg lg:p-gutter-xl text-on-primary flex flex-col justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-md">
                        <div class="inline-flex h-10 w-10 items-center justify-center rounded-md bg-primary-hover text-on-primary">
                            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">visibility</span>
                        </div>
                        <h3 class="font-headline text-headline-md text-on-primary">Visi</h3>
                        <p class="font-body text-body-lg text-on-primary text-pretty">
                            Menjadi lembaga pengelola penelitian dan pengabdian kepada masyarakat yang unggul di tingkat ASEAN dalam menghasilkan inovasi ilmu pengetahuan, teknologi, dan pemberdayaan masyarakat yang berkelanjutan pada tahun 2030.
                        </p>
                    </div>
                    <span class="font-label text-label-sm text-primary-container">Renstra LPPM 2025&ndash;2030</span>
                </div>

                <div class="lg:col-span-7 rounded-lg border border-outline-variant bg-surface p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                    <h3 class="font-headline text-headline-md text-primary">Misi Strategis</h3>
                    <ul class="flex flex-col gap-gutter-md">
                        <li class="flex items-start gap-gutter-md">
                            <span class="material-symbols-outlined text-title-md text-accent-text shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <p class="font-body text-body-md text-on-surface">Menyelenggarakan tata kelola pendanaan riset yang transparan, akuntabel, dan berorientasi pada luaran bereputasi internasional serta kekayaan intelektual.</p>
                        </li>
                        <li class="flex items-start gap-gutter-md">
                            <span class="material-symbols-outlined text-title-md text-accent-text shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <p class="font-body text-body-md text-on-surface">Memperluas hilirisasi hasil penelitian melalui kemitraan aktif dengan pemerintah daerah, industri nasional, dan komunitas masyarakat.</p>
                        </li>
                        <li class="flex items-start gap-gutter-md">
                            <span class="material-symbols-outlined text-title-md text-accent-text shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <p class="font-body text-body-md text-on-surface">Mengembangkan kapasitas peneliti muda dan kelompok studi lintas program studi melalui klinik proposal, pelatihan metodologi, dan fasilitas laboratorium terpadu.</p>
                        </li>
                        <li class="flex items-start gap-gutter-md">
                            <span class="material-symbols-outlined text-title-md text-accent-text shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <p class="font-body text-body-md text-on-surface">Mendorong program pengabdian masyarakat berbasis riset terapan yang terukur dampaknya bagi kemandirian ekonomi lokal.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Studi & Fasilitas Section -->
    <section id="prodi" class="border-t border-outline-variant bg-surface py-section-sm lg:py-section-lg">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-xl flex flex-col gap-gutter-xl">
            <div class="flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-accent-text">Klaster Keilmuan</span>
                    <h2 class="font-headline text-headline-lg text-primary">Program Studi &amp; Pusat Riset</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                    @forelse ($studyPrograms as $program)
                        <article class="h-full rounded-lg border border-outline-variant bg-surface-card p-gutter-lg flex flex-col justify-between gap-gutter-md">
                            <div class="flex flex-col gap-gutter-sm">
                                <span class="material-symbols-outlined text-headline-md text-accent-text" aria-hidden="true">{{ $programIcons[$program->code] ?? 'school' }}</span>
                                <div class="flex flex-wrap items-center gap-gutter-sm">
                                    <span class="inline-flex items-center rounded-full bg-primary-container px-2.5 py-0.5 font-mono text-mono-sm text-on-primary-container">{{ $program->code }}</span>
                                    <span class="font-label text-label-sm text-on-surface-variant">{{ $program->degree }}</span>
                                </div>
                                <h3 class="font-title text-title-md text-primary break-words">{{ $program->name }}</h3>
                                <p class="font-body text-body-md text-on-surface-variant">{{ $program->description }}</p>
                            </div>
                            @if ($program->metric)
                                <span class="font-label text-label-sm text-primary tabular-nums">{{ $program->metric }}</span>
                            @endif
                        </article>
                    @empty
                        <p class="font-body text-body-md text-on-surface-variant">Belum ada data program studi.</p>
                    @endforelse
                </div>
            </div>

            <div id="fasilitas" class="flex flex-col gap-gutter-lg pt-gutter-xl border-t border-outline-variant">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-accent-text">Infrastruktur Pendukung</span>
                    <h2 class="font-headline text-headline-md text-primary">Fasilitas Riset &amp; Layanan LPPM</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                    @forelse ($facilities as $facility)
                        <article class="h-full rounded-lg border border-outline-variant bg-surface-card p-gutter-lg flex flex-col gap-gutter-sm">
                            <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">{{ $facility->icon ?: 'science' }}</span>
                            <h3 class="font-title text-title-md text-primary break-words">{{ $facility->name }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $facility->description }}</p>
                            <p class="mt-auto font-label text-label-sm text-on-surface-variant break-words">{{ $facility->location }} &bull; {{ $facility->capacity }}</p>
                        </article>
                    @empty
                        <p class="font-body text-body-md text-on-surface-variant">Belum ada data fasilitas.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Panduan Pengajuan -->
    <div id="panduan-modal" x-show="panduanOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-gutter-md" role="dialog" aria-modal="true" aria-labelledby="panduan-modal-title">
        <div id="panduan-modal-backdrop" x-on:click="panduanOpen = false" class="fixed inset-0 bg-primary/50"></div>
        <div class="relative z-10 w-full max-w-xl max-h-[90vh] overflow-y-auto rounded-xl border border-outline-variant bg-surface-card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
            <div class="flex items-start justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
                <div class="flex flex-col gap-gutter-xs min-w-0">
                    <span class="font-label text-label-sm text-accent-text">Panduan Resmi &bull; Tahun Anggaran 2027</span>
                    <h3 id="panduan-modal-title" class="font-headline text-headline-sm text-primary">Alur Pengajuan Proposal Hibah LPPM</h3>
                </div>
                <button id="panduan-modal-close" type="button" aria-label="Tutup dialog" x-on:click="panduanOpen = false" class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-outline-variant bg-surface-card text-primary hover:bg-surface-subtle shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>

            <ol class="flex flex-col gap-gutter-md">
                <li class="flex items-start gap-gutter-md">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-container font-label text-label-lg text-on-primary-container tabular-nums">1</span>
                    <p class="font-body text-body-md text-on-surface-variant">Pilih skema hibah yang sesuai lalu unduh template proposal resmi pada halaman detail hibah.</p>
                </li>
                <li class="flex items-start gap-gutter-md">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-container font-label text-label-lg text-on-primary-container tabular-nums">2</span>
                    <p class="font-body text-body-md text-on-surface-variant">Lengkapi biodata pengusul, SINTA ID, dan surat pernyataan mitra (jika ada) sesuai persyaratan skema.</p>
                </li>
                <li class="flex items-start gap-gutter-md">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-container font-label text-label-lg text-on-primary-container tabular-nums">3</span>
                    <p class="font-body text-body-md text-on-surface-variant">Unggah dokumen PDF melalui Portal Usulan SIM-LPPM sebelum batas akhir pukul 23.59 WIB.</p>
                </li>
                <li class="flex items-start gap-gutter-md">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-container font-label text-label-lg text-on-primary-container tabular-nums">4</span>
                    <p class="font-body text-body-md text-on-surface-variant">Pantau status verifikasi administratif dan jadwal presentasi reviewer melalui kanal Pengumuman Resmi.</p>
                </li>
            </ol>

            <div class="flex justify-end gap-gutter-sm border-t border-outline-variant pt-gutter-md">
                <button id="panduan-modal-dismiss" type="button" x-on:click="panduanOpen = false" class="inline-flex items-center justify-center rounded-md bg-primary px-gutter-lg py-2.5 font-label text-label-lg text-on-primary hover:bg-primary-hover">
                    Tutup
                </button>
            </div>
        </div>
    </div>
@endsection
