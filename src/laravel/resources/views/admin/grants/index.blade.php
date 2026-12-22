@extends('layouts.admin')

@section('title', 'Manajemen Data Hibah — Admin LPPM')

@php
    $statCards = [
        ['id' => 'stat-total', 'label' => 'Total Skema', 'value' => $stats['total'], 'class' => 'text-primary'],
        ['id' => 'stat-open', 'label' => 'Status Buka', 'value' => $stats['open'], 'class' => 'text-accent-text'],
        ['id' => 'stat-review', 'label' => 'Dalam Review', 'value' => $stats['review'], 'class' => 'text-warning'],
        ['id' => 'stat-closed', 'label' => 'Ditutup', 'value' => $stats['closed'], 'class' => 'text-on-surface-variant'],
    ];
@endphp

@section('content')
    <div
        x-data="adminGrantsFilter({
            grants: @js($filterRows),
            totalCount: {{ $totalCount }},
            initial: {
                scheme: @js($filters['scheme_type']),
                funding: @js($filters['funding_source']),
                status: @js($filters['status']),
                query: @js($filters['search'])
            }
        })"
        class="flex min-w-0 flex-col gap-gutter-lg"
    >
        <div class="flex flex-col items-stretch justify-between gap-gutter-md sm:flex-row sm:items-end">
            <div class="flex min-w-0 flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-accent-text">Master Data &bull; grants</span>
                <h1 class="font-headline text-headline-md text-primary sm:text-headline-lg">Daftar Skema Hibah</h1>
            </div>
            <div class="flex flex-col items-stretch gap-gutter-sm sm:flex-row sm:items-center">
                <span id="admin-count-badge" class="font-label text-label-lg tabular-nums text-on-surface-variant" x-text="'Menampilkan ' + filteredCount + ' dari ' + totalCount + ' skema'">Menampilkan {{ $grants->count() }} dari {{ $totalCount }} skema</span>
                <a href="{{ route('admin.grants.create') }}" class="inline-flex shrink-0 items-center justify-center gap-gutter-xs rounded-md bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                    <span>Tambah Hibah</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-gutter-md lg:grid-cols-4">
            @foreach ($statCards as $card)
                <div class="flex min-w-0 flex-col gap-gutter-xs rounded-lg border border-outline-variant bg-surface-card p-gutter-md">
                    <span class="font-label text-label-sm text-on-surface-variant">{{ $card['label'] }}</span>
                    <span id="{{ $card['id'] }}" class="font-headline text-headline-md tabular-nums {{ $card['class'] }}">{{ $card['value'] }}</span>
                </div>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.grants.index') }}" x-on:submit.prevent class="flex flex-col gap-gutter-md rounded-lg border border-outline-variant bg-surface-card p-gutter-md">
            <div class="grid grid-cols-1 gap-gutter-sm sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
                <div class="min-w-0 lg:col-span-3">
                    <label for="admin-filter-scheme" class="mb-1 block font-label text-label-sm text-on-surface-variant">Jenis Skema</label>
                    <select id="admin-filter-scheme" name="scheme_type" x-model="scheme" class="w-full min-w-0 rounded-md border border-outline-variant bg-surface px-3 py-2 font-label text-label-lg text-on-surface focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent">
                        <option value="all">Jenis: Semua</option>
                        @foreach (\App\Models\Grant::SCHEME_LABELS as $value => $label)
                            <option value="{{ $value }}">Jenis: {{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="min-w-0 lg:col-span-3">
                    <label for="admin-filter-funding" class="mb-1 block font-label text-label-sm text-on-surface-variant">Sumber Dana</label>
                    <select id="admin-filter-funding" name="funding_source" x-model="funding" class="w-full min-w-0 rounded-md border border-outline-variant bg-surface px-3 py-2 font-label text-label-lg text-on-surface focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent">
                        <option value="all">Sumber: Semua</option>
                        @foreach (\App\Models\Grant::FUNDING_LABELS as $value => $label)
                            <option value="{{ $value }}">Sumber: {{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="min-w-0 lg:col-span-2">
                    <label for="admin-filter-status" class="mb-1 block font-label text-label-sm text-on-surface-variant">Status</label>
                    <select id="admin-filter-status" name="status" x-model="status" class="w-full min-w-0 rounded-md border border-outline-variant bg-surface px-3 py-2 font-label text-label-lg text-on-surface focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent">
                        <option value="all">Status: Semua</option>
                        @foreach (\App\Models\Grant::STATUS_LABELS as $value => $label)
                            <option value="{{ $value }}">Status: {{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="min-w-0 sm:col-span-2 lg:col-span-4">
                    <label for="admin-search" class="mb-1 block font-label text-label-sm text-on-surface-variant">Cari Skema</label>
                    <div class="relative flex min-w-0 items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-title-md text-on-surface-variant" aria-hidden="true">search</span>
                        <input id="admin-search" name="search" type="search" x-model="query" value="{{ $filters['search'] }}" placeholder="Cari kode, slug, atau nama skema..." class="w-full min-w-0 rounded-md border border-outline-variant bg-surface py-2 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent">
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <p class="font-body text-body-md text-on-surface-variant">Filter dan pencarian diterapkan langsung tanpa memuat ulang halaman.</p>
                <a href="{{ route('admin.grants.index') }}" x-show="scheme !== 'all' || funding !== 'all' || status !== 'all' || query.trim() !== ''" x-cloak class="inline-flex shrink-0 items-center gap-1.5 rounded-md border border-outline-variant bg-surface px-3 py-1.5 font-label text-label-sm text-on-surface-variant hover:border-primary hover:text-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">restart_alt</span>
                    <span>Reset Filter</span>
                </a>
            </div>
        </form>

        <div class="min-w-0 overflow-hidden rounded-lg border border-outline-variant bg-surface-card">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface">
                            <th class="px-gutter-md py-3 font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Kode</th>
                            <th class="px-gutter-md py-3 font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Nama Skema</th>
                            <th class="px-gutter-md py-3 font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Jenis</th>
                            <th class="px-gutter-md py-3 font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Sumber Dana</th>
                            <th class="px-gutter-md py-3 font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Plafon Dana</th>
                            <th class="px-gutter-md py-3 font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Batas Akhir</th>
                            <th class="px-gutter-md py-3 font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Status</th>
                            <th class="px-gutter-md py-3 text-right font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($grants as $grant)
                            @php
                                $schemeClass = $grant->scheme_type === 'pengabdian'
                                    ? 'bg-accent-container text-on-accent-container'
                                    : 'bg-primary-container text-on-primary-container';
                                $statusClass = match ($grant->status) {
                                    'open' => 'bg-success-container text-on-success-container',
                                    'review' => 'bg-warning-container text-on-warning-container',
                                    default => 'bg-surface-subtle text-on-surface-variant',
                                };
                            @endphp
                            <tr x-show="isVisible({{ $grant->id }})" class="transition-colors duration-150 hover:bg-surface">
                                <td class="whitespace-nowrap px-gutter-md py-3.5 font-mono text-mono-sm text-accent-text">{{ $grant->code ?: '-' }}</td>
                                <td class="px-gutter-md py-3.5">
                                    <div class="flex max-w-md min-w-0 flex-col gap-0.5">
                                        <span class="break-words font-title text-title-md text-primary">{{ $grant->title }}</span>
                                        <span class="break-all font-mono text-mono-sm text-on-surface-variant">{{ $grant->slug }}</span>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-gutter-md py-3.5">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $schemeClass }}">{{ $grant->schemeLabel() }}</span>
                                </td>
                                <td class="whitespace-nowrap px-gutter-md py-3.5 font-body text-body-md text-on-surface-variant">{{ $grant->fundingLabel() }}</td>
                                <td class="whitespace-nowrap px-gutter-md py-3.5 font-label text-label-lg tabular-nums text-primary">{{ \App\Support\Format::rupiah($grant->budget_max) }}</td>
                                <td class="whitespace-nowrap px-gutter-md py-3.5 font-body text-body-md tabular-nums text-on-surface-variant">{{ \App\Support\Format::tanggal($grant->close_date) }}</td>
                                <td class="whitespace-nowrap px-gutter-md py-3.5">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $statusClass }}">{{ $grant->statusLabel() }}</span>
                                </td>
                                <td class="whitespace-nowrap px-gutter-md py-3.5 text-right">
                                    <div class="inline-flex items-center gap-gutter-xs">
                                        <a href="{{ route('grants.show', $grant->slug) }}" target="_blank" rel="noopener noreferrer" aria-label="Lihat detail {{ $grant->title }}" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-outline-variant bg-surface-card text-primary hover:bg-primary-container">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                                        </a>
                                        <a href="{{ route('admin.grants.edit', $grant) }}" aria-label="Edit {{ $grant->title }}" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-outline-variant bg-surface-card text-primary hover:bg-primary-container">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        </a>
                                        <form action="{{ route('admin.grants.destroy', $grant) }}" method="POST" class="inline-flex" onsubmit="return confirm('Hapus skema hibah ini? Tindakan tidak dapat dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus {{ $grant->title }}" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-outline-variant bg-surface-card text-error hover:bg-error-container">
                                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div x-show="filteredCount === 0" x-cloak class="flex flex-col items-center gap-gutter-sm p-gutter-xl text-center">
                <span class="material-symbols-outlined text-headline-md text-on-surface-variant" aria-hidden="true">table_rows</span>
                <p class="font-body text-body-md text-on-surface-variant">Tidak ada data skema hibah yang sesuai dengan pencarian.</p>
            </div>
        </div>
    </div>
@endsection
