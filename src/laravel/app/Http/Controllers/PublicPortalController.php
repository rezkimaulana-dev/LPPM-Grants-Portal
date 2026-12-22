<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Grant;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Support\Format;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PublicPortalController extends Controller
{
    private const STATUS_ORDER = [
        'open' => 0,
        'review' => 1,
        'closed' => 2,
    ];

    public function home(): View
    {
        $grants = Grant::query()
            ->get()
            ->sortBy(function (Grant $grant) {
                return [
                    self::STATUS_ORDER[$grant->status] ?? 9,
                    $grant->close_date?->timestamp ?? PHP_INT_MAX,
                    $grant->title,
                ];
            })
            ->values();

        $periods = $grants
            ->map(fn (Grant $grant) => $grant->periodYear())
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $grantFilterData = $grants->map(function (Grant $grant) {
            $eligibilityText = collect($grant->eligibility ?? [])
                ->map(function ($item) {
                    if (is_string($item)) {
                        return $item;
                    }

                    return trim(($item['title'] ?? '').' '.($item['description'] ?? ''));
                })
                ->implode(' ');

            return [
                'slug' => $grant->slug,
                'scheme' => $grant->scheme_type,
                'funding' => $grant->funding_source,
                'status' => $grant->status,
                'period' => $grant->periodYear() ?? '',
                'search' => mb_strtolower(implode(' ', array_filter([
                    $grant->code,
                    $grant->slug,
                    $grant->title,
                    $grant->schemeLabel(),
                    $grant->fundingLabel(),
                    $grant->statusLabel(),
                    $grant->card_summary,
                    $grant->summary,
                    $eligibilityText,
                ]))),
            ];
        })->values();

        $posts = Post::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        $announcements = Announcement::query()
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        $studyPrograms = StudyProgram::query()->orderBy('id')->get();

        $facilities = Facility::query()->orderBy('id')->get();

        return view('public.home', [
            'grants' => $grants,
            'periods' => $periods,
            'grantFilterData' => $grantFilterData,
            'posts' => $posts,
            'announcements' => $announcements,
            'studyPrograms' => $studyPrograms,
            'facilities' => $facilities,
        ]);
    }

    public function showGrant(string $slug): View|Response
    {
        $grant = Grant::query()->where('slug', $slug)->first();

        if (! $grant) {
            return response()->view('public.grant-detail', ['grant' => null], 404);
        }

        $documents = is_array($grant->documents) && count($grant->documents)
            ? $grant->documents
            : [[
                'name' => 'Buku Panduan Resmi LPPM',
                'meta' => 'PDF • Pembaruan 2027',
                'icon' => 'picture_as_pdf',
            ]];

        $timeline = is_array($grant->timeline) && count($grant->timeline)
            ? $grant->timeline
            : [
                [
                    'title' => 'Penerimaan Proposal',
                    'date' => Format::tanggal($grant->open_date, true).' – '.Format::tanggal($grant->close_date, true),
                    'state' => $grant->isOpen() ? 'Berlangsung' : $grant->statusLabel(),
                    'description' => 'Periode pengajuan proposal melalui SIM-LPPM.',
                ],
                [
                    'title' => 'Seleksi Administrasi & Evaluasi Substansi',
                    'date' => 'Setelah batas akhir pengajuan',
                    'state' => '',
                    'description' => 'Verifikasi kelengkapan dokumen dan penilaian oleh panel reviewer LPPM.',
                ],
                [
                    'title' => 'Penetapan Penerima & Kontrak',
                    'date' => 'Mengikuti jadwal resmi LPPM',
                    'state' => '',
                    'description' => 'Pengumuman penerima dana dan penandatanganan kontrak pelaksanaan.',
                ],
            ];

        return view('public.grant-detail', [
            'grant' => $grant,
            'documents' => $documents,
            'timeline' => $timeline,
            'eligibility' => is_array($grant->eligibility) ? $grant->eligibility : [],
        ]);
    }

    public function legacyGrant(Request $request): RedirectResponse
    {
        $slug = trim((string) $request->query('slug', ''));

        if ($slug === '') {
            $firstSlug = Grant::query()->orderBy('id')->value('slug');

            if (! $firstSlug) {
                return redirect()->route('home');
            }

            $slug = $firstSlug;
        }

        return redirect()->route('grants.show', ['slug' => $slug]);
    }

    public function posts(): View
    {
        $posts = Post::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        return view('public.posts', ['posts' => $posts]);
    }

    public function showPost(string $slug): View|Response
    {
        $post = Post::query()->where('slug', $slug)->first();

        if (! $post) {
            return response()->view('public.post-detail', ['post' => null], 404);
        }

        $relatedPosts = Post::query()
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->limit(2)
            ->get();

        return view('public.post-detail', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function announcements(): View
    {
        $announcements = Announcement::query()
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        return view('public.announcements', ['announcements' => $announcements]);
    }

    public function showAnnouncement(int $id): View|Response
    {
        $announcement = Announcement::query()->find($id);

        if (! $announcement) {
            return response()->view('public.announcement-detail', ['announcement' => null], 404);
        }

        $otherAnnouncements = Announcement::query()
            ->where('id', '!=', $announcement->id)
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('public.announcement-detail', [
            'announcement' => $announcement,
            'otherAnnouncements' => $otherAnnouncements,
        ]);
    }
}
