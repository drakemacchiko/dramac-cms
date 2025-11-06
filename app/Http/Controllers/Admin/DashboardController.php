<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tenant = app(\App\Models\Tenant::class);

        $stats = [];
        
        if ($user->hasRole('super_admin')) {
            $stats = [
                'total_tenants' => \App\Models\Tenant::count(),
                'active_tenants' => \App\Models\Tenant::where('active', true)->count(),
                'total_users' => \App\Models\User::count(),
                'total_pages' => \App\Models\Page::count(),
                'total_posts' => \App\Models\Post::count(),
            ];
        } elseif ($tenant) {
            $stats = [
                'pages' => \App\Models\Page::where('tenant_id', $tenant->id)->count(),
                'published_pages' => \App\Models\Page::where('tenant_id', $tenant->id)->where('status', 'published')->count(),
                'posts' => \App\Models\Post::where('tenant_id', $tenant->id)->count(),
                'published_posts' => \App\Models\Post::where('tenant_id', $tenant->id)->where('status', 'published')->count(),
                'media_files' => \App\Models\Media::where('tenant_id', $tenant->id)->count(),
                'users' => \App\Models\User::where('tenant_id', $tenant->id)->count(),
            ];
        }

        return view('admin.dashboard', compact('stats', 'user', 'tenant'));
    }
}