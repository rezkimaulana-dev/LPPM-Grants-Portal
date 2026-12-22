@extends('layouts.public')

@section('title', ($post?->title ?? 'Berita Tidak Ditemukan').' | LPPM')

@section('content')
    <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-xl py-section-sm lg:py-section-lg flex flex-col gap-gutter-lg">
        <div>
            <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-gutter-sm font-label text-label-lg text-accent-text hover:underline">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Berita</span>
            </a>
        </div>

        @if (! $post)
            <section class="rounded-xl border border-outline-variant bg-surface-card p-gutter-lg lg:p-gutter-xl text-center flex flex-col items-center gap-gutter-md">
                <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">article</span>
                <h1 class="font-headline text-headline-md text-primary">Berita tidak ditemukan</h1>
                <p class="font-body text-body-md text-on-surface-variant max-w-prose">Berita yang Anda cari tidak tersedia atau tautannya sudah berubah.</p>
                <a href="{{ route('posts.index') }}" class="inline-flex items-center justify-center gap-gutter-sm rounded-md bg-primary px-gutter-lg py-2.5 font-label text-label-lg text-on-primary hover:bg-primary-hover">Lihat Semua Berita</a>
            </section>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <article class="lg:col-span-8 min-w-0 flex flex-col gap-gutter-lg">
                    <header class="flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-x-gutter-sm gap-y-1">
                            <span class="font-label text-label-sm text-accent-text tabular-nums">{{ \App\Support\Format::tanggal($post->published_at, true) }}</span>
                            @if ($post->category)
                                <span class="inline-flex items-center rounded-full bg-surface-subtle px-2.5 py-0.5 font-label text-label-sm text-on-surface-variant">{{ $post->category }}</span>
                            @endif
                        </div>
                        <h1 class="font-headline text-headline-lg text-primary text-balance break-words">{{ $post->title }}</h1>
                        @if ($post->excerpt)
                            <p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $post->excerpt }}</p>
                        @endif
                    </header>

                    @if ($post->cover_image)
                        <div class="w-full overflow-hidden rounded-lg border border-outline-variant bg-surface-subtle aspect-video">
                            <img src="{{ asset($post->cover_image) }}" width="960" height="536" alt="{{ $post->title }}" class="h-full w-full object-cover">
                        </div>
                    @endif

                    <div class="rounded-lg border border-outline-variant bg-surface-card p-gutter-lg lg:p-gutter-xl">
                        <div class="font-body text-body-lg text-on-surface flex flex-col gap-gutter-md break-words">
                            @foreach (preg_split('/\R{2,}/', trim($post->body)) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                </article>

                <aside class="lg:col-span-4 min-w-0 rounded-lg border border-outline-variant bg-surface-card p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm border-b border-outline-variant pb-gutter-md">
                        <span class="material-symbols-outlined text-headline-sm text-accent-text" aria-hidden="true">newspaper</span>
                        <h2 class="font-headline text-headline-sm text-primary">Berita Lainnya</h2>
                    </div>
                    @forelse ($relatedPosts as $related)
                        <a href="{{ route('posts.show', $related->slug) }}" class="flex flex-col gap-1 rounded-md p-2 -mx-2 transition-colors duration-150 hover:bg-surface">
                            <span class="font-label text-label-sm text-accent-text tabular-nums">{{ \App\Support\Format::tanggal($related->published_at) }}</span>
                            <span class="font-title text-title-md text-primary break-words">{{ $related->title }}</span>
                        </a>
                    @empty
                        <p class="font-body text-body-md text-on-surface-variant">Belum ada berita lainnya.</p>
                    @endforelse
                    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-accent-text hover:underline">
                        Semua Berita
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </aside>
            </div>
        @endif
    </div>
@endsection
