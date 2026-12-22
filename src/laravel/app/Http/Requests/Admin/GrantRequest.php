<?php

namespace App\Http\Requests\Admin;

use App\Models\Grant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

abstract class GrantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('slug'))) {
            $this->merge([
                'slug' => Str::lower(trim($this->input('slug'))),
            ]);
        }

        if ($this->input('code') === '') {
            $this->merge(['code' => null]);
        }

        if ($this->input('document_url') === '') {
            $this->merge(['document_url' => null]);
        }

        if ($this->input('card_summary') === '') {
            $this->merge(['card_summary' => null]);
        }

        if ($this->input('quota') === '') {
            $this->merge(['quota' => null]);
        }
    }

    protected function currentGrantId(): int|string|null
    {
        $grant = $this->route('grant');

        if ($grant instanceof Grant) {
            return $grant->getKey();
        }

        return is_numeric($grant) ? (int) $grant : null;
    }

    /**
     * @return array<string, mixed>
     */
    protected function baseRules(): array
    {
        $uniqueSlug = Rule::unique('grants', 'slug');

        if ($currentId = $this->currentGrantId()) {
            $uniqueSlug->ignore($currentId);
        }

        return [
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', $uniqueSlug],
            'code' => ['nullable', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'scheme_type' => ['required', 'string', Rule::in(array_keys(Grant::SCHEME_LABELS))],
            'funding_source' => ['required', 'string', Rule::in(array_keys(Grant::FUNDING_LABELS))],
            'budget_max' => ['required', 'integer', 'min:0', 'max:999999999999999'],
            'open_date' => ['required', 'date'],
            'close_date' => ['required', 'date', 'after_or_equal:open_date'],
            'status' => ['required', 'string', Rule::in(array_keys(Grant::STATUS_LABELS))],
            'summary' => ['required', 'string', 'max:5000'],
            'card_summary' => ['nullable', 'string', 'max:1000'],
            'eligibility' => ['nullable'],
            'eligibility_text' => ['nullable', 'string', 'max:10000'],
            'document_url' => ['nullable', 'string', 'max:2048'],
            'duration_months' => ['nullable', 'integer', 'min:1', 'max:120'],
            'quota' => ['nullable', 'string', 'max:100'],
            'documents' => ['nullable', 'array'],
            'timeline' => ['nullable', 'array'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'close_date.after_or_equal' => 'Tanggal batas akhir harus sama dengan atau setelah tanggal buka.',
            'scheme_type.in' => 'Jenis skema tidak valid.',
            'funding_source.in' => 'Sumber dana tidak valid.',
            'status.in' => 'Status hibah tidak valid.',
            'slug.unique' => 'Slug sudah digunakan oleh skema hibah lain.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
        ];
    }
}
