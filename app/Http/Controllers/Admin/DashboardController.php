<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Post;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'leadsThisWeek' => Lead::where('created_at', '>=', now()->subDays(7))->count(),
            'unreadLeads' => Lead::whereNull('read_at')->count(),
            'quoted' => Lead::where('status', 'quoted')->count(),
            'won' => Lead::where('status', 'won')->count(),
            'callsDue' => Lead::callDue()->orderBy('next_call_on')->take(8)->get(),
            'recentLeads' => Lead::latest()->take(5)->get(),
            'topPosts' => Post::published()->orderByDesc('views')->take(5)->get(),
        ]);
    }
}
