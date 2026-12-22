@extends('layouts.admin')

@section('title', 'Dashboard Admin — LPPM')

@php
    $statCards = [
        ['id' => 'stat-total', 'label' => 'Total Skema', 'value' => $stats['total'], 'class' => 'text-primary'],
        ['id' => 'stat-open', 'label' => 'Status Buka', 'value' => $stats['open'], 'class' => 'text-accent-text'],
        ['id' => 'stat-review', 'label' => 'Dalam Review', 'value' => $stats['review'], 'class' => 'text-warning'],
        ['id' => 'stat-closed', 'label' => 'Ditutup', 'value' => $stats['closed'], 'class' => 'text-on-surface-variant'],
        ['id' => 'stat-posts', 'label' => 'Berita', 'value' => $stats['posts'], 'class' => 'text-primary'],
        ['id' => 'stat-announcements', 'label' => 'Pengumuman', 'value' => $stats['announcements'], 'class' => 'text-primary'],
    ];
@endphp

@section('content')
    <div class="flex min-w-0 flex-col gap-gutter-lg">
        <div class="flex flex-col items-stretch justify-between gap-gutter-md sm:flex-row sm:items-end">
            <div class="flex min-w-0 flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-accent-text">Admin LPPM &bull; Dashboard</span>
                <h1 class="font-headline text-headline-md text-primary sm:text-headline-lg">Dashboard Admin</h1>
                <p class="max-w-prose font-body text-body-md text-on-surface-variant">Ringkasan data hibah, berita, dan pengumuman LPPM.</p>
            </div>
            <a href="{{ route('admin.grants.create') }}" class="inline-flex shrink-0 items-center justify-center gap-gutter-xs rounded-md bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span>Tambah Hibah</span>
            </a>
        </div>

        <div class="grid grid-cols-2 gap-gutter-md sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($statCards as $card)
                <div class="flex min-w-0 flex-col gap-gutter-xs rounded-lg border border-outline-variant bg-surface-card p-gutter-md">
                    <span class="font-label text-label-sm text-on-surface-variant">{{ $card['label'] }}</span>
                    <span id="{{ $card['id'] }}" class="font-headline text-headline-md tabular-nums {{ $card['class'] }}">{{ $card['value'] }}</span>
                </div>
            @endforeach
        </div>

        <section class="flex min-w-0 flex-col gap-gutter-md rounded-lg border border-outline-variant bg-surface-card p-gutter-md lg:p-gutter-lg">
            <div class="flex flex-col items-stretch justify-between gap-gutter-sm sm:flex-row sm:items-center">
                <div class="flex min-w-0 flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-sm text-primary">Skema Hibah Terbaru</h2>
                    <p class="font-body text-body-md text-on-surface-variant">Daftar skema yang terakhir diperbarui.</p>
                </div>
                <a href="{{ route('admin.grants.index') }}" class="inline-flex shrink-0 items-center justify-center gap-gutter-xs rounded-md border border-outline-variant bg-surface-card px-gutter-md py-2 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                    <span>Kelola Semua Hibah</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @if ($recentGrants->isEmpty())
                <div class="flex flex-col items-center gap-gutter-sm rounded-md border border-dashed border-outline-variant p-gutter-lg text-center">
                    <span class="material-symbols-outlined text-headline-md text-on-surface-variant" aria-hidden="true">table_rows</span>
                    <p class="font-body text-body-md text-on-surface-variant">Belum ada skema hibah. Mulai dengan menambahkan data baru.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[680px] border-collapse text-left">
                        <thead>
                            <tr class="border-b border-outline-variant bg-surface">
                                <th class="px-gutter-md py-3 font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Kode</th>
                                <th class="px-gutter-md py-3 font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Nama Skema</th>
                                <th class="px-gutter-md py-3 font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Status</th>
                                <th class="px-gutter-md py-3 font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Batas Akhir</th>
                                <th class="px-gutter-md py-3 text-right font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @foreach ($recentGrants as $grant)
                                @php
                                    $statusClass = match ($grant->status) {
                                        'open' => 'bg-success-container text-on-success-container',
                                        'review' => 'bg-warning-container text-on-warning-container',
                                        default => 'bg-surface-subtle text-on-surface-variant',
                                    };
                                @endphp
                                <tr class="transition-colors duration-150 hover:bg-surface">
                                    <td class="whitespace-nowrap px-gutter-md py-3.5 font-mono text-mono-sm text-accent-text">{{ $grant->code ?: '-' }}</td>
                                    <td class="px-gutter-md py-3.5 font-title text-title-md text-primary">
                                        <span class="block max-w-md break-words">{{ $grant->title }}</span>
                                        <span class="block font-label text-label-sm text-on-surface-variant">{{ $grant->schemeLabel() }} &bull; {{ $grant->fundingLabel() }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-gutter-md py-3.5">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $statusClass }}">{{ $grant->statusLabel() }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-gutter-md py-3.5 font-body text-body-md tabular-nums text-on-surface-variant">{{ \App\Support\Format::tanggal($grant->close_date) }}</td>
                                    <td class="whitespace-nowrap px-gutter-md py-3.5 text-right">
                                        <a href="{{ route('admin.grants.edit', $grant) }}" aria-label="Edit {{ $grant->title }}" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-outline-variant bg-surface-card text-primary hover:bg-primary-container">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
