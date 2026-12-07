<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\FlightSchedule;
use App\Models\Page;
use App\Models\Post;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'posts_total' => Post::count(),
            'posts_published' => Post::published()->count(),
            'pages_total' => Page::count(),
            'flights_active' => FlightSchedule::active()->count(),
            'messages_total' => ContactMessage::count(),
        ];

        $latestPosts = Post::query()
            ->with('category')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestPosts'));
    }
}
