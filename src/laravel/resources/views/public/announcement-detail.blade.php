@extends('layouts.public')

@section('title', ($announcement?->title ?? 'Pengumuman Tidak Ditemukan').' | LPPM')

@section('content')
    <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-xl py-section-sm lg:py-section-lg flex flex-col gap-gutter-lg">
        <div>
            <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-accent-text hover:underline">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Pengumuman</span>
            </a>
        </div>

        @if (! $announcement)
            <section class="rounded-xl border border-outline-variant bg-surface-card p-gutter-lg lg:p-gutter-xl text-center flex flex-col items-center gap-gutter-md">
                <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">campaign</span>
                <h1 class="font-headline text-headline-md text-primary">Pengumuman tidak ditemukan</h1>
                <p class="font-body text-body-md text-on-surface-variant max-w-prose">Pengumuman yang Anda cari tidak tersedia atau tautannya sudah berubah.</p>
                <a href="{{ route('announcements.index') }}" class="inline-flex items-center justify-center gap-gutter-sm rounded-md bg-primary px-gutter-lg py-2.5 font-label text-label-lg text-on-primary hover:bg-primary-hover">Lihat Semua Pengumuman</a>
            </section>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <article class="lg:col-span-8 min-w-0 rounded-lg border border-outline-variant bg-surface-card p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <span class="font-mono text-mono-sm text-accent-text break-all">{{ $announcement->number ?: 'PENGUMUMAN' }}</span>
                        @if ($announcement->is_pinned)
                            <span class="inline-flex items-center rounded-full bg-accent-container px-2.5 py-0.5 font-label text-label-sm text-on-accent-container">Penting</span>
                        @endif
                    </div>
                    <h1 class="font-headline text-headline-lg text-primary text-balance break-words">{{ $announcement->title }}</h1>
                    <div class="flex flex-wrap items-center gap-x-gutter-md gap-y-1 border-b border-outline-variant pb-gutter-md font-label text-label-sm text-on-surface-variant">
                        <span class="tabular-nums">Diterbitkan {{ \App\Support\Format::tanggal($announcement->published_at, true) }}</span>
                        @if ($announcement->expires_at)
                            <span class="tabular-nums">Berlaku hingga {{ \App\Support\Format::tanggal($announcement->expires_at, true) }}</span>
                        @endif
                    </div>
                    <div class="font-body text-body-lg text-on-surface flex flex-col gap-gutter-md break-words">
                        @foreach (preg_split('/\R{2,}/', trim($announcement->body)) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </article>

                <aside class="lg:col-span-4 min-w-0 rounded-lg border border-outline-variant bg-surface-card p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm border-b border-outline-variant pb-gutter-md">
                        <span class="material-symbols-outlined text-headline-sm text-accent-text" aria-hidden="true">campaign</span>
                        <h2 class="font-headline text-headline-sm text-primary">Pengumuman Lainnya</h2>
                    </div>
                    @forelse ($otherAnnouncements as $other)
                        <a href="{{ route('announcements.show', $other->id) }}" class="flex flex-col gap-1 rounded-md p-2 -mx-2 transition-colors duration-150 hover:bg-surface">
                            <span class="font-label text-label-sm text-accent-text tabular-nums">{{ \App\Support\Format::tanggal($other->published_at) }}</span>
                            <span class="font-title text-title-md text-primary break-words">{{ $other->title }}</span>
                        </a>
                    @empty
                        <p class="font-body text-body-md text-on-surface-variant">Belum ada pengumuman lainnya.</p>
                    @endforelse
                    <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-accent-text hover:underline">
                        Semua Pengumuman
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </aside>
            </div>
        @endif
    </div>
@endsection
