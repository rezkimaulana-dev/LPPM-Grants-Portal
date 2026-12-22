<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Grant;
use App\Models\Post;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => Grant::query()->count(),
            'open' => Grant::query()->where('status', 'open')->count(),
            'review' => Grant::query()->where('status', 'review')->count(),
            'closed' => Grant::query()->where('status', 'closed')->count(),
            'posts' => Post::query()->count(),
            'announcements' => Announcement::query()->count(),
        ];

        $recentGrants = Grant::query()
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentGrants' => $recentGrants,
        ]);
    }
}
