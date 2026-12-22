<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGrantRequest;
use App\Http\Requests\Admin\UpdateGrantRequest;
use App\Models\Grant;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GrantController extends Controller
{
    public function index(Request $request): View
    {
        $schemeFilter = $this->queryFilter($request, 'scheme_type', array_keys(Grant::SCHEME_LABELS));
        $fundingFilter = $this->queryFilter($request, 'funding_source', array_keys(Grant::FUNDING_LABELS));
        $statusFilter = $this->queryFilter($request, 'status', array_keys(Grant::STATUS_LABELS));
        $search = $this->searchQuery($request);

        $query = Grant::query();

        if ($schemeFilter !== 'all') {
            $query->where('scheme_type', $schemeFilter);
        }

        if ($fundingFilter !== 'all') {
            $query->where('funding_source', $fundingFilter);
        }

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        if ($search !== '') {
            $term = '%'.$search.'%';

            $query->where(function (Builder $builder) use ($term) {
                $builder->whereLike('title', $term, caseSensitive: false)
                    ->orWhereLike('slug', $term, caseSensitive: false)
                    ->orWhereLike('code', $term, caseSensitive: false)
                    ->orWhereLike('summary', $term, caseSensitive: false);
            });
        }

        $grants = $query
            ->orderBy('close_date')
            ->orderBy('id')
            ->get();

        $allGrants = Grant::query()->get();

        $stats = [
            'total' => $allGrants->count(),
            'open' => $allGrants->where('status', 'open')->count(),
            'review' => $allGrants->where('status', 'review')->count(),
            'closed' => $allGrants->where('status', 'closed')->count(),
        ];

        $filterRows = $grants->map(fn (Grant $grant) => [
            'id' => $grant->id,
            'scheme' => $grant->scheme_type,
            'funding' => $grant->funding_source,
            'status' => $grant->status,
            'search' => mb_strtolower(implode(' ', array_filter([
                $grant->code,
                $grant->slug,
                $grant->title,
                $grant->schemeLabel(),
                $grant->fundingLabel(),
                $grant->statusLabel(),
                $grant->summary,
            ]))),
        ])->values();

        return view('admin.grants.index', [
            'grants' => $grants,
            'stats' => $stats,
            'filterRows' => $filterRows,
            'filters' => [
                'scheme_type' => $schemeFilter,
                'funding_source' => $fundingFilter,
                'status' => $statusFilter,
                'search' => $search,
            ],
            'totalCount' => $stats['total'],
        ]);
    }

    public function create(): View
    {
        $grant = new Grant([
            'scheme_type' => 'penelitian',
            'funding_source' => 'internal',
            'status' => 'open',
            'budget_max' => 0,
            'duration_months' => 12,
        ]);

        return view('admin.grants.create', [
            'grant' => $grant,
        ]);
    }

    public function store(StoreGrantRequest $request): RedirectResponse
    {
        Grant::query()->create($this->payload($request));

        return redirect()
            ->route('admin.grants.index')
            ->with('success', 'Skema hibah berhasil ditambahkan.');
    }

    public function edit(Grant $grant): View
    {
        return view('admin.grants.edit', [
            'grant' => $grant,
        ]);
    }

    public function update(UpdateGrantRequest $request, Grant $grant): RedirectResponse
    {
        $grant->update($this->payload($request));

        return redirect()
            ->route('admin.grants.index')
            ->with('success', 'Skema hibah berhasil diperbarui.');
    }

    public function destroy(Grant $grant): RedirectResponse
    {
        $grant->delete();

        return redirect()
            ->route('admin.grants.index')
            ->with('success', 'Skema hibah berhasil dihapus.');
    }

    private function queryFilter(Request $request, string $key, array $allowed): string
    {
        $value = $request->query($key, 'all');

        if (! is_string($value) || ! in_array($value, $allowed, true)) {
            return 'all';
        }

        return $value;
    }

    private function searchQuery(Request $request): string
    {
        $value = $request->query('search', $request->query('q', ''));

        return is_string($value) ? trim($value) : '';
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(StoreGrantRequest|UpdateGrantRequest $request): array
    {
        $data = $request->validated();
        $hasEligibilityText = $request->exists('eligibility_text');

        unset($data['eligibility_text']);

        if ($hasEligibilityText) {
            $data['eligibility'] = $this->parseEligibility($request->input('eligibility_text'));
        } elseif (array_key_exists('eligibility', $data)) {
            $data['eligibility'] = $this->normalizeEligibility($data['eligibility']);
        }

        return $data;
    }

    /**
     * @return array<int, array{title: string, description: string}>
     */
    private function parseEligibility(mixed $value): array
    {
        if (! is_string($value)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $value) ?: [];

        return collect($lines)
            ->map(fn (string $line) => trim($line))
            ->filter(fn (string $line) => $line !== '')
            ->map(function (string $line) {
                $parts = preg_split('/\s*\|\s*/', $line, 2) ?: [];

                if (count($parts) === 2 && trim($parts[0]) !== '' && trim($parts[1]) !== '') {
                    return [
                        'title' => trim($parts[0]),
                        'description' => trim($parts[1]),
                    ];
                }

                return [
                    'title' => '',
                    'description' => $line,
                ];
            })
            ->values()
            ->all();
    }

    private function normalizeEligibility(mixed $value): mixed
    {
        if (is_string($value)) {
            return $this->parseEligibility($value);
        }

        if (! is_array($value)) {
            return [];
        }

        return array_values(array_filter($value, function ($item) {
            if ($item === null) {
                return false;
            }

            return ! (is_string($item) && trim($item) === '');
        }));
    }
}
