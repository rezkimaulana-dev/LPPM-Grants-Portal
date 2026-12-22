@extends('layouts.public')

@section('title', 'Berita Terbaru | LPPM')

@section('content')
    <section class="py-section-sm lg:py-section-lg">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs border-b border-outline-variant pb-gutter-md">
                <span class="font-label text-label-sm text-accent-text">Kabar Akademik</span>
                <h1 class="font-headline text-headline-lg text-primary">Berita Terbaru LPPM</h1>
                <p class="font-body text-body-md text-on-surface-variant max-w-prose">Informasi riset, pengabdian masyarakat, hilirisasi inovasi, dan capaian akademik terbaru.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse ($posts as $post)
                    <article class="h-full rounded-lg border border-outline-variant bg-surface-card overflow-hidden flex flex-col transition-colors duration-150 hover:border-accent">
                        <a href="{{ route('posts.show', $post->slug) }}" class="block aspect-video w-full overflow-hidden bg-surface-subtle">
                            @if ($post->cover_image)
                                <img src="{{ asset($post->cover_image) }}" width="960" height="536" loading="lazy" alt="{{ $post->title }}" class="h-full w-full object-cover">
                            @endif
                        </a>
                        <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-x-gutter-sm gap-y-1">
                                <span class="font-label text-label-sm text-accent-text tabular-nums">{{ \App\Support\Format::tanggal($post->published_at) }}</span>
                                @if ($post->category)
                                    <span class="inline-flex items-center rounded-full bg-surface-subtle px-2 py-0.5 font-label text-label-sm text-on-surface-variant">{{ $post->category }}</span>
                                @endif
                            </div>
                            <h2 class="font-title text-title-md text-primary break-words">
                                <a href="{{ route('posts.show', $post->slug) }}" class="hover:underline">{{ $post->title }}</a>
                            </h2>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $post->excerpt }}</p>
                            <a href="{{ route('posts.show', $post->slug) }}" class="mt-auto inline-flex items-center gap-1.5 pt-gutter-sm font-label text-label-lg text-accent-text hover:underline">
                                Baca Selengkapnya
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="font-body text-body-md text-on-surface-variant">Belum ada berita yang dipublikasikan.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
