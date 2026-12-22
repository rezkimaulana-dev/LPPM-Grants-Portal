<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grant extends Model
{
    public const SCHEME_LABELS = [
        'penelitian' => 'Penelitian',
        'pengabdian' => 'Pengabdian',
        'kolaborasi' => 'Kolaborasi',
    ];

    public const FUNDING_LABELS = [
        'internal' => 'Internal LPPM',
        'kemdiktisaintek' => 'Kemdiktisaintek',
        'mitra' => 'Mitra Industri',
    ];

    public const STATUS_LABELS = [
        'open' => 'Buka',
        'review' => 'Review',
        'closed' => 'Tutup',
    ];

    protected $fillable = [
        'slug',
        'code',
        'title',
        'scheme_type',
        'funding_source',
        'budget_max',
        'open_date',
        'close_date',
        'status',
        'summary',
        'card_summary',
        'eligibility',
        'document_url',
        'duration_months',
        'quota',
        'documents',
        'timeline',
    ];

    protected function casts(): array
    {
        return [
            'budget_max' => 'integer',
            'open_date' => 'date',
            'close_date' => 'date',
            'eligibility' => 'array',
            'documents' => 'array',
            'timeline' => 'array',
            'duration_months' => 'integer',
        ];
    }

    public function schemeLabel(): string
    {
        return self::SCHEME_LABELS[$this->scheme_type] ?? (string) $this->scheme_type;
    }

    public function fundingLabel(): string
    {
        return self::FUNDING_LABELS[$this->funding_source] ?? (string) $this->funding_source;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? (string) $this->status;
    }

    public function periodYear(): ?string
    {
        return $this->close_date?->format('Y');
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    public function applyLabel(): string
    {
        return match ($this->status) {
            'open' => 'Ajukan Proposal',
            'review' => 'Sedang Dalam Review',
            default => 'Periode Ditutup',
        };
    }
}
