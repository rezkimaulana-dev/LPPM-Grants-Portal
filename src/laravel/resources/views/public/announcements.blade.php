@extends('layouts.public')

@section('title', 'Pengumuman Resmi | LPPM')

@section('content')
    <section class="py-section-sm lg:py-section-lg">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs border-b border-outline-variant pb-gutter-md">
                <span class="font-label text-label-sm text-accent-text">Informasi Resmi</span>
                <h1 class="font-headline text-headline-lg text-primary">Pengumuman LPPM</h1>
                <p class="font-body text-body-md text-on-surface-variant max-w-prose">Pengumuman resmi terkait jadwal seleksi, pelaporan hibah, insentif publikasi, dan pedoman penelitian.</p>
            </div>

            <div class="flex flex-col gap-gutter-md">
                @forelse ($announcements as $announcement)
                    <article class="rounded-lg border border-outline-variant bg-surface-card p-gutter-lg flex flex-col gap-gutter-sm transition-colors duration-150 hover:border-accent">
                        <div class="flex flex-wrap items-center justify-between gap-x-gutter-sm gap-y-1">
                            <span class="font-mono text-mono-sm text-accent-text break-all">{{ $announcement->number ?: 'PENGUMUMAN' }}</span>
                            <div class="flex flex-wrap items-center gap-gutter-sm">
                                @if ($announcement->is_pinned)
                                    <span class="inline-flex items-center rounded-full bg-accent-container px-2 py-0.5 font-label text-label-sm text-on-accent-container">Penting</span>
                                @endif
                                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ \App\Support\Format::tanggal($announcement->published_at) }}</span>
                            </div>
                        </div>
                        <h2 class="font-title text-title-md text-primary break-words">
                            <a href="{{ route('announcements.show', $announcement->id) }}" class="hover:underline">{{ $announcement->title }}</a>
                        </h2>
                        <p class="font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($announcement->body, 180) }}</p>
                        <a href="{{ route('announcements.show', $announcement->id) }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-accent-text hover:underline">
                            Baca Pengumuman
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </article>
                @empty
                    <p class="font-body text-body-md text-on-surface-variant">Belum ada pengumuman resmi.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
