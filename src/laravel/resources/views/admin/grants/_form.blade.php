@php
    $currentEligibilityText = old('eligibility_text');

    if ($currentEligibilityText === null) {
        $currentEligibilityText = collect($grant->eligibility ?? [])
            ->map(function ($item) {
                if (is_array($item)) {
                    $title = trim((string) ($item['title'] ?? ''));
                    $description = trim((string) ($item['description'] ?? ''));

                    if ($title !== '' && $description !== '') {
                        return $title.' | '.$description;
                    }

                    return $title !== '' ? $title : $description;
                }

                return (string) $item;
            })
            ->filter()
            ->implode("\n");
    }

    $openDateValue = old('open_date', $grant->open_date?->format('Y-m-d') ?? '');
    $closeDateValue = old('close_date', $grant->close_date?->format('Y-m-d') ?? '');
    $inputClass = 'w-full min-w-0 rounded-md border border-outline-variant bg-surface px-3 py-2 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent';
    $labelClass = 'font-label text-label-sm text-on-surface-variant';
    $errorClass = 'font-body text-body-md text-error';
@endphp

<form
    method="POST"
    action="{{ $action }}"
    x-data="{
        title: @js(old('title', $grant->title ?? '')),
        slug: @js(old('slug', $grant->slug ?? '')),
        slugEdited: @js(old('slug', $grant->slug ?? '') !== ''),
        openDate: @js($openDateValue),
        syncSlug() {
            if (this.slugEdited) return;
            this.slug = this.title
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }
    }"
    class="flex min-w-0 flex-col gap-gutter-md rounded-xl border border-outline-variant bg-surface-card p-gutter-md lg:p-gutter-lg"
>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 gap-gutter-md md:grid-cols-2">
        <div class="flex min-w-0 flex-col gap-gutter-xs md:col-span-2">
            <label for="title" class="{{ $labelClass }}">Nama Skema Hibah <span class="text-error">*</span></label>
            <input id="title" name="title" type="text" x-model="title" x-on:input="syncSlug()" value="{{ old('title', $grant->title) }}" required maxlength="255" placeholder="Contoh: Hibah Riset Unggulan Perguruan Tinggi" class="{{ $inputClass }} @error('title') border-error @enderror">
            @error('title')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex min-w-0 flex-col gap-gutter-xs">
            <label for="slug" class="{{ $labelClass }}">Slug <span class="text-error">*</span></label>
            <input id="slug" name="slug" type="text" x-model="slug" x-on:input="slugEdited = true" value="{{ old('slug', $grant->slug) }}" required maxlength="255" placeholder="hibah-riset-unggulan-perguruan-tinggi" class="{{ $inputClass }} font-mono text-mono-sm @error('slug') border-error @enderror">
            <p class="font-body text-body-md text-on-surface-variant">Unik, huruf kecil, angka, tanda hubung, atau garis bawah.</p>
            @error('slug')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex min-w-0 flex-col gap-gutter-xs">
            <label for="code" class="{{ $labelClass }}">Kode Skema</label>
            <input id="code" name="code" type="text" value="{{ old('code', $grant->code) }}" maxlength="50" placeholder="HIB-RUPT-2027" class="{{ $inputClass }} font-mono text-mono-sm @error('code') border-error @enderror">
            @error('code')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex min-w-0 flex-col gap-gutter-xs">
            <label for="scheme_type" class="{{ $labelClass }}">Jenis Skema <span class="text-error">*</span></label>
            <select id="scheme_type" name="scheme_type" required class="{{ $inputClass }} @error('scheme_type') border-error @enderror">
                @foreach (\App\Models\Grant::SCHEME_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected(old('scheme_type', $grant->scheme_type) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('scheme_type')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex min-w-0 flex-col gap-gutter-xs">
            <label for="funding_source" class="{{ $labelClass }}">Sumber Dana <span class="text-error">*</span></label>
            <select id="funding_source" name="funding_source" required class="{{ $inputClass }} @error('funding_source') border-error @enderror">
                @foreach (\App\Models\Grant::FUNDING_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected(old('funding_source', $grant->funding_source) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('funding_source')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex min-w-0 flex-col gap-gutter-xs">
            <label for="status" class="{{ $labelClass }}">Status <span class="text-error">*</span></label>
            <select id="status" name="status" required class="{{ $inputClass }} @error('status') border-error @enderror">
                @foreach (\App\Models\Grant::STATUS_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $grant->status) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex min-w-0 flex-col gap-gutter-xs">
            <label for="budget_max" class="{{ $labelClass }}">Plafon Dana (Rp) <span class="text-error">*</span></label>
            <input id="budget_max" name="budget_max" type="number" min="0" step="1" value="{{ old('budget_max', $grant->budget_max ?? 0) }}" required placeholder="150000000" class="{{ $inputClass }} tabular-nums @error('budget_max') border-error @enderror">
            @error('budget_max')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2 md:col-span-2">
            <div class="flex min-w-0 flex-col gap-gutter-xs">
                <label for="open_date" class="{{ $labelClass }}">Tanggal Buka <span class="text-error">*</span></label>
                <input id="open_date" name="open_date" type="date" x-model="openDate" value="{{ $openDateValue }}" required class="{{ $inputClass }} tabular-nums @error('open_date') border-error @enderror">
                @error('open_date')
                    <p class="{{ $errorClass }}">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex min-w-0 flex-col gap-gutter-xs">
                <label for="close_date" class="{{ $labelClass }}">Tanggal Tutup <span class="text-error">*</span></label>
                <input id="close_date" name="close_date" type="date" x-bind:min="openDate" value="{{ $closeDateValue }}" required class="{{ $inputClass }} tabular-nums @error('close_date') border-error @enderror">
                @error('close_date')
                    <p class="{{ $errorClass }}">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2 md:col-span-2">
            <div class="flex min-w-0 flex-col gap-gutter-xs">
                <label for="duration_months" class="{{ $labelClass }}">Durasi (bulan)</label>
                <input id="duration_months" name="duration_months" type="number" min="1" max="120" step="1" value="{{ old('duration_months', $grant->duration_months) }}" placeholder="12" class="{{ $inputClass }} tabular-nums @error('duration_months') border-error @enderror">
                @error('duration_months')
                    <p class="{{ $errorClass }}">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex min-w-0 flex-col gap-gutter-xs">
                <label for="quota" class="{{ $labelClass }}">Kuota Penerimaan</label>
                <input id="quota" name="quota" type="text" value="{{ old('quota', $grant->quota) }}" maxlength="100" placeholder="25 Judul" class="{{ $inputClass }} @error('quota') border-error @enderror">
                @error('quota')
                    <p class="{{ $errorClass }}">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex min-w-0 flex-col gap-gutter-xs md:col-span-2">
            <label for="summary" class="{{ $labelClass }}">Ringkasan <span class="text-error">*</span></label>
            <textarea id="summary" name="summary" rows="4" required maxlength="5000" placeholder="Jelaskan tujuan, cakupan, dan luaran skema hibah..." class="{{ $inputClass }} @error('summary') border-error @enderror">{{ old('summary', $grant->summary) }}</textarea>
            @error('summary')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex min-w-0 flex-col gap-gutter-xs md:col-span-2">
            <label for="card_summary" class="{{ $labelClass }}">Ringkasan Kartu</label>
            <textarea id="card_summary" name="card_summary" rows="2" maxlength="1000" placeholder="Ringkasan singkat untuk kartu di halaman publik." class="{{ $inputClass }} @error('card_summary') border-error @enderror">{{ old('card_summary', $grant->card_summary) }}</textarea>
            @error('card_summary')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex min-w-0 flex-col gap-gutter-xs md:col-span-2">
            <label for="eligibility_text" class="{{ $labelClass }}">Syarat Kelayakan</label>
            <textarea id="eligibility_text" name="eligibility_text" rows="5" placeholder="Satu syarat per baris. Format opsional: Judul | Deskripsi" class="{{ $inputClass }} @error('eligibility_text') border-error @enderror">{{ $currentEligibilityText }}</textarea>
            <p class="font-body text-body-md text-on-surface-variant">Tulis satu syarat per baris. Gunakan pemisah <span class="font-mono text-mono-sm">Judul | Deskripsi</span> bila ingin memisahkan judul dan penjelasan.</p>
            @error('eligibility_text')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex min-w-0 flex-col gap-gutter-xs md:col-span-2">
            <label for="document_url" class="{{ $labelClass }}">Tautan Dokumen Panduan</label>
            <input id="document_url" name="document_url" type="text" value="{{ old('document_url', $grant->document_url) }}" maxlength="2048" placeholder="https://... atau #dokumen-panduan" class="{{ $inputClass }} break-all @error('document_url') border-error @enderror">
            @error('document_url')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex flex-col-reverse gap-gutter-sm border-t border-outline-variant pt-gutter-md sm:flex-row sm:justify-end">
        <a href="{{ route('admin.grants.index') }}" class="inline-flex items-center justify-center rounded-md border border-outline-variant bg-surface-card px-gutter-md py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-surface-subtle">
            Batal
        </a>
        <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs rounded-md bg-primary px-gutter-lg py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            <span>Simpan Data</span>
        </button>
    </div>
</form>
