<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Page;
use App\Models\Post;
use App\Models\Tenant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;

class PublicController extends Controller
{
    protected $tenant;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->tenant = $request->get('tenant');
            View::share('tenant', $this->tenant);
            return $next($request);
        });
    }

    public function home()
    {
        // Try to find a home page, otherwise show latest content
        $homepage = Cache::remember(
            "tenant.{$this->tenant->id}.homepage",
            now()->addHours(1),
            fn() => Page::where('tenant_id', $this->tenant->id)
                ->where('slug', 'home')
                ->where('status', 'published')
                ->first()
        );

        if ($homepage) {
            return $this->showPage($homepage);
        }

        // Show recent posts if no homepage
        $recentPosts = Post::where('tenant_id', $this->tenant->id)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->with(['user', 'categories', 'tags'])
            ->orderBy('published_at', 'desc')
            ->take(6)
            ->get();

        return view('frontend.home', compact('recentPosts'));
    }

    public function showPage($slug = null)
    {
        if ($slug instanceof Page) {
            $page = $slug;
        } else {
            $page = Cache::remember(
                "tenant.{$this->tenant->id}.page.{$slug}",
                now()->addHours(1),
                fn() => Page::where('tenant_id', $this->tenant->id)
                    ->where('slug', $slug)
                    ->where('status', 'published')
                    ->with(['parent', 'children'])
                    ->firstOrFail()
            );
        }

        // Build breadcrumbs
        $breadcrumbs = $this->buildBreadcrumbs($page);

        // Get page template
        $template = $page->template ?: 'default';

        // Try specific template first, fall back to default
        $viewName = "frontend.pages.{$template}";
        if (!view()->exists($viewName)) {
            $viewName = 'frontend.pages.default';
        }

        return view($viewName, compact('page', 'breadcrumbs'));
    }

    public function showPost($slug)
    {
        $post = Cache::remember(
            "tenant.{$this->tenant->id}.post.{$slug}",
            now()->addMinutes(30),
            fn() => Post::where('tenant_id', $this->tenant->id)
                ->where('slug', $slug)
                ->where('status', 'published')
                ->where('published_at', '<=', now())
                ->with(['user', 'categories', 'tags'])
                ->firstOrFail()
        );

        // Get related posts
        $relatedPosts = $this->getRelatedPosts($post);

        return view('frontend.posts.show', compact('post', 'relatedPosts'));
    }

    public function blogIndex(Request $request)
    {
        $query = Post::where('tenant_id', $this->tenant->id)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->with(['user', 'categories', 'tags']);

        // Filter by category
        if ($request->has('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by tag
        if ($request->has('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('excerpt', 'like', "%{$searchTerm}%")
                  ->orWhere('content', 'like', "%{$searchTerm}%");
            });
        }

        $posts = $query->orderBy('published_at', 'desc')
            ->paginate(12);

        // Get categories for sidebar
        $categories = Cache::remember(
            "tenant.{$this->tenant->id}.blog.categories",
            now()->addHours(2),
            fn() => $this->tenant->categories()
                ->whereHas('posts', function ($q) {
                    $q->where('status', 'published')
                      ->where('published_at', '<=', now());
                })
                ->withCount('posts')
                ->get()
        );

        return view('frontend.blog.index', compact('posts', 'categories'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query)) {
            return redirect()->back()->with('error', 'Please enter a search term.');
        }

        // Search in pages
        $pages = Page::where('tenant_id', $this->tenant->id)
            ->where('status', 'published')
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%")
                  ->orWhere('meta_description', 'like', "%{$query}%");
            })
            ->get();

        // Search in posts
        $posts = Post::where('tenant_id', $this->tenant->id)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%");
            })
            ->with(['user', 'categories'])
            ->get();

        $totalResults = $pages->count() + $posts->count();

        return view('frontend.search.results', compact('pages', 'posts', 'query', 'totalResults'));
    }

    public function sitemap()
    {
        $pages = Page::where('tenant_id', $this->tenant->id)
            ->where('status', 'published')
            ->select('slug', 'updated_at', 'created_at')
            ->get();

        $posts = Post::where('tenant_id', $this->tenant->id)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->select('slug', 'updated_at', 'published_at')
            ->get();

        return response()->view('frontend.sitemap', compact('pages', 'posts'))
            ->header('Content-Type', 'application/xml');
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'g-recaptcha-response' => 'required|captcha'
        ]);

        // Store contact submission
        $contact = $this->tenant->contacts()->create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Send notification email
        // TODO: Implement email notification

        return redirect()->back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }

    protected function buildBreadcrumbs($page)
    {
        $breadcrumbs = collect();
        $current = $page;

        while ($current) {
            $breadcrumbs->prepend([
                'title' => $current->title,
                'url' => route('frontend.page', ['tenant' => $this->tenant->slug, 'slug' => $current->slug])
            ]);
            $current = $current->parent;
        }

        // Add home
        $breadcrumbs->prepend([
            'title' => 'Home',
            'url' => route('frontend.home', ['tenant' => $this->tenant->slug])
        ]);

        return $breadcrumbs;
    }

    protected function getRelatedPosts($post, $limit = 3)
    {
        return Post::where('tenant_id', $this->tenant->id)
            ->where('id', '!=', $post->id)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->where(function ($query) use ($post) {
                // Get posts from same categories
                $query->whereHas('categories', function ($q) use ($post) {
                    $q->whereIn('id', $post->categories->pluck('id'));
                });
            })
            ->with(['user', 'categories'])
            ->orderBy('published_at', 'desc')
            ->take($limit)
            ->get();
    }
}