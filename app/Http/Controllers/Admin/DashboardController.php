<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Notice, User, Category};

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_notices'    => Notice::count(),
            'pending_notices'  => Notice::where('status', 'pending')->count(),
            'total_users'      => User::count(),
            'total_categories' => Category::count(),
            'published_today'  => Notice::whereDate('published_at', now())->count(),
        ];

        $recent_notices = Notice::with(['user', 'category'])->latest()->limit(5)->get();
        $recent_users = User::latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_notices', 'recent_users'));
    }
}
