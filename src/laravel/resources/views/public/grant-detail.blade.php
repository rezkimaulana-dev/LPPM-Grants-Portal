@extends('layouts.public')

@section('title', 'Detail Hibah — '.($grant?->title ?? 'Tidak Ditemukan').' | LPPM')

@section('content')
    <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-xl py-section-sm lg:py-section-lg flex flex-col gap-gutter-xl">
        <div>
            <a href="{{ route('home') }}#hibah" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-accent-text hover:underline">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Hibah</span>
            </a>
        </div>

        @if (! $grant)
            <section id="grant-not-found" class="rounded-xl border border-outline-variant bg-surface-card p-gutter-lg lg:p-gutter-xl text-center flex flex-col items-center gap-gutter-md">
                <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">search_off</span>
                <h1 class="font-headline text-headline-md text-primary">Skema hibah tidak ditemukan</h1>
                <p class="font-body text-body-md text-on-surface-variant max-w-prose">Skema yang Anda cari tidak tersedia atau tautannya sudah berubah. Silakan kembali ke katalog hibah untuk memilih skema lainnya.</p>
                <a href="{{ route('home') }}#hibah" class="inline-flex items-center justify-center gap-gutter-sm rounded-md bg-primary px-gutter-lg py-2.5 font-label text-label-lg text-on-primary hover:bg-primary-hover">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    Lihat Semua Hibah
                </a>
            </section>
        @else
            @php
                $schemeClass = $grant->scheme_type === 'pengabdian'
                    ? 'bg-accent-container text-on-accent-container'
                    : 'bg-primary-container text-on-primary-container';
                $statusClass = match ($grant->status) {
                    'open' => 'bg-success-container text-on-success-container',
                    'review' => 'bg-warning-container text-on-warning-container',
                    default => 'bg-surface-subtle text-on-surface-variant',
                };
                $docUrl = $grant->document_url ?: '#dokumen-panduan';
                $isExternalDoc = ! str_starts_with($docUrl, '#');
            @endphp

            <div id="grant-detail-content" class="flex flex-col gap-gutter-xl">
                <!-- Grant Header Card -->
                <section class="rounded-xl border border-outline-variant bg-surface-card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
                    <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-gutter-lg">
                        <div class="flex flex-col gap-gutter-md max-w-3xl min-w-0">
                            <div class="flex flex-wrap items-center gap-gutter-sm">
                                <span id="grant-scheme-badge" class="inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm {{ $schemeClass }}">{{ $grant->schemeLabel() }}</span>
                                <span id="grant-status-badge" class="inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm {{ $statusClass }}">{{ $grant->statusLabel() }}</span>
                                <span id="grant-funding-badge" class="inline-flex items-center rounded-full bg-surface-subtle px-3 py-1 font-label text-label-sm text-on-surface-variant">{{ $grant->fundingLabel() }}</span>
                                <span id="grant-code" class="font-mono text-mono-sm text-on-surface-variant break-all">KODE: {{ $grant->code ?: $grant->slug }}</span>
                            </div>
                            <h1 id="grant-title" class="font-headline text-headline-lg text-primary text-balance break-words">
                                {{ $grant->title }}
                            </h1>
                            <p id="grant-summary" class="font-body text-body-lg text-on-surface-variant text-pretty">
                                {{ $grant->summary }}
                            </p>
                        </div>

                        <div id="ajukan" class="flex flex-col sm:flex-row lg:flex-col gap-gutter-sm shrink-0 lg:w-64">
                            @if ($grant->isOpen())
                                <button id="btn-ajukan-proposal" type="button" x-on:click="showToast('Mengarahkan ke formulir pengajuan SIM-LPPM (simulasi prototipe)...')" class="inline-flex w-full items-center justify-center gap-gutter-sm rounded-md bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">upload_file</span>
                                    <span id="btn-ajukan-label">Ajukan Proposal</span>
                                </button>
                            @else
                                <button id="btn-ajukan-proposal" type="button" disabled title="Pengajuan hanya tersedia untuk skema berstatus Buka." class="inline-flex w-full items-center justify-center gap-gutter-sm rounded-md bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary disabled:cursor-not-allowed disabled:opacity-50">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">upload_file</span>
                                    <span id="btn-ajukan-label">{{ $grant->applyLabel() }}</span>
                                </button>
                            @endif
                            <a id="btn-document" href="{{ $docUrl }}" @if ($isExternalDoc) target="_blank" rel="noopener noreferrer" @endif class="inline-flex w-full items-center justify-center gap-gutter-sm rounded-md border border-outline-variant bg-surface-card px-gutter-lg py-3 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">description</span>
                                <span>Dokumen Panduan</span>
                            </a>
                        </div>
                    </div>

                    <!-- Key Grant Metrics Strip -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md pt-gutter-lg border-t border-outline-variant">
                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <span class="font-label text-label-sm text-on-surface-variant">Plafon Dana Maksimal</span>
                            <span id="grant-budget" class="font-headline text-base sm:text-headline-sm text-primary tabular-nums break-words">{{ \App\Support\Format::rupiah($grant->budget_max) }}</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <span class="font-label text-label-sm text-on-surface-variant">Batas Akhir Unggah</span>
                            <span id="grant-deadline" class="font-headline text-base sm:text-headline-sm text-primary tabular-nums break-words">{{ \App\Support\Format::tanggal($grant->close_date) }}</span>
                            <span id="grant-open-note" class="font-label text-label-sm text-on-surface-variant">Dibuka {{ \App\Support\Format::tanggal($grant->open_date) }}</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <span class="font-label text-label-sm text-on-surface-variant">Durasi Pelaksanaan</span>
                            <span id="grant-duration" class="font-headline text-base sm:text-headline-sm text-primary tabular-nums break-words">{{ $grant->duration_months ? $grant->duration_months.' Bulan' : '-' }}</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <span class="font-label text-label-sm text-on-surface-variant">Kuota Penerimaan</span>
                            <span id="grant-quota" class="font-headline text-base sm:text-headline-sm text-primary tabular-nums break-words">{{ $grant->quota ?: '-' }}</span>
                        </div>
                    </div>
                </section>

                <!-- Detail Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                    <div class="lg:col-span-7 flex flex-col gap-gutter-xl min-w-0">
                        <!-- Syarat Kelayakan -->
                        <section class="rounded-lg border border-outline-variant bg-surface-card p-gutter-lg flex flex-col gap-gutter-md">
                            <div class="flex items-center gap-gutter-sm border-b border-outline-variant pb-gutter-md">
                                <span class="material-symbols-outlined text-headline-sm text-accent-text" aria-hidden="true">fact_check</span>
                                <h2 class="font-headline text-headline-md text-primary">Syarat Kelayakan Pengusul</h2>
                            </div>

                            <ul id="grant-eligibility-list" class="flex flex-col gap-gutter-md">
                                @forelse ($eligibility as $item)
                                    @php
                                        $itemTitle = is_array($item) ? ($item['title'] ?? '') : '';
                                        $itemDescription = is_array($item) ? ($item['description'] ?? '') : (string) $item;
                                    @endphp
                                    <li class="flex items-start gap-gutter-md">
                                        <span class="material-symbols-outlined text-title-md text-accent-text shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                        <div class="flex flex-col gap-gutter-xs min-w-0">
                                            @if ($itemTitle)
                                                <span class="font-title text-title-md text-primary break-words">{{ $itemTitle }}</span>
                                            @endif
                                            @if ($itemDescription)
                                                <p class="font-body text-body-md text-on-surface-variant">{{ $itemDescription }}</p>
                                            @endif
                                        </div>
                                    </li>
                                @empty
                                    <li class="flex items-start gap-gutter-md">
                                        <span class="material-symbols-outlined text-title-md text-accent-text shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                        <p class="font-body text-body-md text-on-surface-variant">Syarat kelayakan mengikuti buku panduan resmi LPPM tahun berjalan.</p>
                                    </li>
                                @endforelse
                            </ul>
                        </section>

                        <!-- Dokumen Panduan & Template -->
                        <section id="dokumen-panduan" class="rounded-lg border border-outline-variant bg-surface-card p-gutter-lg flex flex-col gap-gutter-md scroll-mt-24">
                            <div class="flex items-center gap-gutter-sm border-b border-outline-variant pb-gutter-md">
                                <span class="material-symbols-outlined text-headline-sm text-accent-text" aria-hidden="true">folder_open</span>
                                <h2 class="font-headline text-headline-md text-primary">Dokumen Panduan &amp; Template</h2>
                            </div>

                            <div id="grant-documents" class="divide-y divide-outline-variant">
                                @foreach ($documents as $doc)
                                    @php
                                        $docName = $doc['name'] ?? 'Dokumen Panduan';
                                        $docMeta = $doc['meta'] ?? '';
                                        $docIcon = $doc['icon'] ?? 'description';
                                    @endphp
                                    <div class="py-gutter-md first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                                        <div class="flex items-start gap-gutter-md min-w-0">
                                            <span class="material-symbols-outlined text-headline-sm text-primary shrink-0 mt-0.5" aria-hidden="true">{{ $docIcon }}</span>
                                            <div class="flex flex-col gap-gutter-xs min-w-0">
                                                <span class="font-title text-title-md text-primary break-words">{{ $docName }}</span>
                                                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $docMeta }}</span>
                                            </div>
                                        </div>
                                        <button type="button" data-doc-name="{{ $docName }}" x-on:click="showToast(@js('Mengunduh '.$docName.' (simulasi prototipe)...'))" class="doc-download shrink-0 inline-flex items-center justify-center gap-gutter-xs rounded-md border border-outline-variant bg-surface px-gutter-md py-2 font-label text-label-lg text-primary hover:bg-primary-container">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
                                            <span>Unduh</span>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    </div>

                    <!-- Timeline -->
                    <aside class="lg:col-span-5 rounded-lg border border-outline-variant bg-surface-card p-gutter-lg flex flex-col gap-gutter-md min-w-0">
                        <div class="flex items-center gap-gutter-sm border-b border-outline-variant pb-gutter-md">
                            <span class="material-symbols-outlined text-headline-sm text-accent-text" aria-hidden="true">timeline</span>
                            <h2 class="font-headline text-headline-md text-primary">Timeline Pelaksanaan</h2>
                        </div>

                        <ol id="grant-timeline" class="flex flex-col gap-gutter-lg">
                            @foreach ($timeline as $index => $step)
                                @php
                                    $state = $step['state'] ?? '';
                                    $isActive = $state === 'Berlangsung';
                                    $isDone = in_array($state, ['Selesai', 'Ditutup'], true);
                                    $circleClass = $isActive
                                        ? 'bg-success-container text-on-success-container'
                                        : ($isDone ? 'bg-surface-subtle text-on-surface-variant' : 'bg-primary-container text-on-primary-container');
                                    $stateClass = $isActive
                                        ? 'bg-success-container text-on-success-container'
                                        : ($isDone ? 'bg-surface-subtle text-on-surface-variant' : 'bg-primary-container text-on-primary-container');
                                @endphp
                                <li class="flex items-start gap-gutter-md {{ $index > 0 ? 'border-t border-outline-variant pt-gutter-md' : '' }}">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $circleClass }} font-label text-label-lg tabular-nums">{{ $index + 1 }}</div>
                                    <div class="flex flex-col gap-gutter-xs min-w-0">
                                        <div class="flex flex-wrap items-center gap-gutter-sm">
                                            <span class="font-title text-title-md text-primary break-words">{{ $step['title'] ?? '' }}</span>
                                            @if ($state)
                                                <span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $stateClass }}">{{ $state }}</span>
                                            @endif
                                        </div>
                                        @if (! empty($step['date']))
                                            <span class="font-label text-label-sm text-accent-text tabular-nums">{{ $step['date'] }}</span>
                                        @endif
                                        @if (! empty($step['description']))
                                            <p class="font-body text-body-md text-on-surface-variant">{{ $step['description'] }}</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </aside>
                </div>
            </div>
        @endif
    </div>
@endsection
