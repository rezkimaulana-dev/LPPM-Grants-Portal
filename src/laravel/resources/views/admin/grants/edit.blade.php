@extends('layouts.admin')

@section('title', 'Edit Skema Hibah — Admin LPPM')

@section('content')
    <div class="flex min-w-0 flex-col gap-gutter-lg">
        <div class="flex min-w-0 flex-col gap-gutter-xs">
            <a href="{{ route('admin.grants.index') }}" class="inline-flex items-center gap-gutter-xs self-start font-label text-label-lg text-accent-text hover:underline">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Hibah</span>
            </a>
            <span class="font-label text-label-sm text-accent-text">Master Data &bull; grants</span>
            <h1 class="font-headline text-headline-md text-primary sm:text-headline-lg">Edit Skema Hibah</h1>
            <p class="max-w-prose break-words font-body text-body-md text-on-surface-variant">{{ $grant->title }}</p>
        </div>

        @include('admin.grants._form', [
            'action' => route('admin.grants.update', $grant),
            'method' => 'PUT',
        ])

        <section class="flex flex-col items-stretch justify-between gap-gutter-md rounded-xl border border-error/30 bg-surface-card p-gutter-md sm:flex-row sm:items-center lg:p-gutter-lg">
            <div class="flex min-w-0 flex-col gap-gutter-xs">
                <h2 class="font-headline text-headline-sm text-error">Hapus Skema Hibah</h2>
                <p class="font-body text-body-md text-on-surface-variant">Skema yang dihapus tidak dapat dikembalikan dan akan hilang dari portal publik.</p>
            </div>
            <form action="{{ route('admin.grants.destroy', $grant) }}" method="POST" class="shrink-0" onsubmit="return confirm('Hapus skema hibah ini? Tindakan tidak dapat dibatalkan.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex w-full items-center justify-center gap-gutter-xs rounded-md border border-error bg-surface-card px-gutter-md py-2.5 font-label text-label-lg text-error transition-colors duration-150 hover:bg-error-container sm:w-auto">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                    <span>Hapus Hibah</span>
                </button>
            </form>
        </section>
    </div>
@endsection
