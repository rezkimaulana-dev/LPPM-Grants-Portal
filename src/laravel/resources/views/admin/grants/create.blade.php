@extends('layouts.admin')

@section('title', 'Tambah Skema Hibah — Admin LPPM')

@section('content')
    <div class="flex min-w-0 flex-col gap-gutter-lg">
        <div class="flex min-w-0 flex-col gap-gutter-xs">
            <a href="{{ route('admin.grants.index') }}" class="inline-flex items-center gap-gutter-xs self-start font-label text-label-lg text-accent-text hover:underline">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Hibah</span>
            </a>
            <span class="font-label text-label-sm text-accent-text">Master Data &bull; grants</span>
            <h1 class="font-headline text-headline-md text-primary sm:text-headline-lg">Tambah Skema Hibah</h1>
            <p class="max-w-prose font-body text-body-md text-on-surface-variant">Lengkapi data skema hibah baru. Kolom bertanda bintang wajib diisi.</p>
        </div>

        @include('admin.grants._form', [
            'action' => route('admin.grants.store'),
            'method' => 'POST',
        ])
    </div>
@endsection
