<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Page;
use App\Models\Post;
use App\Models\Tenant;
use App\Models\Category;
use App\Models\Tag;
use App\Models\ContactForm;
use App\Models\NavigationMenu;
use App\Models\ThemeSettings;
use App\Models\Widget;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class FrontendController extends Controller
{
    protected $tenant;
    protected $themeSettings;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->tenant = $request->get('tenant');
            $this->themeSettings = $this->getThemeSettings();
            
            View::share('tenant', $this->tenant);
            View::share('themeSettings', $this->themeSettings);
            View::share('navigation', $this->getNavigation());
            View::share('widgets', $this->getWidgets());
            
            return $next($request);
        });
    }

    public function home()
    {
        // Try to find a home page, otherwise show latest content
        $homepage = Cache::remember(
            "tenant.{$this->tenant->id}.homepage",
            3600,
            function () {
                return Page::where('tenant_id', $this->tenant->id)
                    ->where('is_homepage', true)
                    ->where('status', 'published')
                    ->first();
            }
        );

        if ($homepage) {
            return $this->renderPage($homepage);
        }

        // Show blog-style homepage with latest posts
        $posts = Cache::remember(
            "tenant.{$this->tenant->id}.latest_posts",
            1800,
            function () {
                return Post::where('tenant_id', $this->tenant->id)
                    ->where('status', 'published')
                    ->where('published_at', '<=', now())
                    ->with(['categories', 'tags', 'media'])
                    ->latest('published_at')
                    ->take(6)
                    ->get();
            }
        );

        $featuredPosts = $posts->where('is_featured', true)->take(3);
        $recentPosts = $posts->take(6);

        return $this->renderView('frontend.home', [
            'featuredPosts' => $featuredPosts,
            'recentPosts' => $recentPosts,
            'seo' => [
                'title' => $this->tenant->name,
                'description' => $this->tenant->description,
            ]
        ]);
    }

    public function page($slug)
    {
        $page = Cache::remember(
            "tenant.{$this->tenant->id}.page.{$slug}",
            3600,
            function () use ($slug) {
                return Page::where('tenant_id', $this->tenant->id)
                    ->where('slug', $slug)
                    ->where('status', 'published')
                    ->with(['media', 'children'])
                    ->firstOrFail();
            }
        );

        return $this->renderPage($page);
    }

    public function post($slug)
    {
        $post = Cache::remember(
            "tenant.{$this->tenant->id}.post.{$slug}",
            3600,
            function () use ($slug) {
                return Post::where('tenant_id', $this->tenant->id)
                    ->where('slug', $slug)
                    ->where('status', 'published')
                    ->where('published_at', '<=', now())
                    ->with(['categories', 'tags', 'media'])
                    ->firstOrFail();
            }
        );

        // Get related posts
        $relatedPosts = Cache::remember(
            "tenant.{$this->tenant->id}.post.{$slug}.related",
            1800,
            function () use ($post) {
                $categoryIds = $post->categories->pluck('id');
                
                return Post::where('tenant_id', $this->tenant->id)
                    ->where('id', '!=', $post->id)
                    ->where('status', 'published')
                    ->where('published_at', '<=', now())
                    ->whereHas('categories', function ($query) use ($categoryIds) {
                        $query->whereIn('categories.id', $categoryIds);
                    })
                    ->with(['categories', 'media'])
                    ->latest('published_at')
                    ->take(3)
                    ->get();
            }
        );

        return $this->renderView('frontend.post', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'seo' => [
                'title' => $post->seo_title ?: $post->title,
                'description' => $post->seo_description ?: Str::limit(strip_tags($post->content), 160),
                'keywords' => $post->seo_keywords,
                'og_image' => $post->featured_image_url,
            ]
        ]);
    }

    public function blog(Request $request)
    {
        $query = Post::where('tenant_id', $this->tenant->id)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->with(['categories', 'tags', 'media']);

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
        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('content', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('excerpt', 'LIKE', "%{$searchTerm}%");
            });
        }

        $posts = $query->latest('published_at')->paginate(12);

        return $this->renderView('frontend.blog', [
            'posts' => $posts,
            'categories' => $this->getCategories(),
            'tags' => $this->getTags(),
            'currentSearch' => $request->search,
            'seo' => [
                'title' => 'Blog - ' . $this->tenant->name,
                'description' => 'Latest articles and updates from ' . $this->tenant->name,
            ]
        ]);
    }

    public function category($slug)
    {
        $category = Category::where('tenant_id', $this->tenant->id)
            ->where('slug', $slug)
            ->firstOrFail();

        $posts = Post::where('tenant_id', $this->tenant->id)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->whereHas('categories', function ($query) use ($category) {
                $query->where('categories.id', $category->id);
            })
            ->with(['categories', 'tags', 'media'])
            ->latest('published_at')
            ->paginate(12);

        return $this->renderView('frontend.category', [
            'category' => $category,
            'posts' => $posts,
            'seo' => [
                'title' => $category->name . ' - ' . $this->tenant->name,
                'description' => $category->description ?: "Articles in {$category->name} category",
            ]
        ]);
    }

    public function tag($slug)
    {
        $tag = Tag::where('tenant_id', $this->tenant->id)
            ->where('slug', $slug)
            ->firstOrFail();

        $posts = Post::where('tenant_id', $this->tenant->id)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->whereHas('tags', function ($query) use ($tag) {
                $query->where('tags.id', $tag->id);
            })
            ->with(['categories', 'tags', 'media'])
            ->latest('published_at')
            ->paginate(12);

        return $this->renderView('frontend.tag', [
            'tag' => $tag,
            'posts' => $posts,
            'seo' => [
                'title' => $tag->name . ' - ' . $this->tenant->name,
                'description' => "Articles tagged with {$tag->name}",
            ]
        ]);
    }

    public function contact()
    {
        $form = ContactForm::where('tenant_id', $this->tenant->id)
            ->where('slug', 'contact')
            ->where('is_active', true)
            ->first();

        if (!$form) {
            abort(404);
        }

        return $this->renderView('frontend.contact', [
            'form' => $form,
            'seo' => [
                'title' => 'Contact Us - ' . $this->tenant->name,
                'description' => 'Get in touch with ' . $this->tenant->name,
            ]
        ]);
    }

    protected function renderPage($page)
    {
        $template = $page->template ?: 'default';
        $viewName = "frontend.pages.{$template}";
        
        if (!view()->exists($viewName)) {
            $viewName = 'frontend.page';
        }

        return $this->renderView($viewName, [
            'page' => $page,
            'seo' => [
                'title' => $page->seo_title ?: $page->title,
                'description' => $page->seo_description ?: Str::limit(strip_tags($page->content), 160),
                'keywords' => $page->seo_keywords,
                'og_image' => $page->featured_image_url,
            ]
        ]);
    }

    protected function renderView($view, $data = [])
    {
        $theme = $this->themeSettings->theme_name ?? 'default';
        $themeView = "themes.{$theme}.{$view}";
        
        if (view()->exists($themeView)) {
            return view($themeView, $data);
        }
        
        return view($view, $data);
    }

    protected function getThemeSettings()
    {
        return Cache::remember(
            "tenant.{$this->tenant->id}.theme_settings",
            3600,
            function () {
                return ThemeSettings::firstOrCreate(
                    ['tenant_id' => $this->tenant->id],
                    ['theme_name' => 'default']
                );
            }
        );
    }

    protected function getNavigation()
    {
        return Cache::remember(
            "tenant.{$this->tenant->id}.navigation",
            3600,
            function () {
                return NavigationMenu::where('tenant_id', $this->tenant->id)
                    ->where('is_active', true)
                    ->with(['items' => function ($query) {
                        $query->where('is_active', true)
                              ->with(['children' => function ($q) {
                                  $q->where('is_active', true)->orderBy('order');
                              }]);
                    }])
                    ->get()
                    ->keyBy('location');
            }
        );
    }

    protected function getWidgets()
    {
        return Cache::remember(
            "tenant.{$this->tenant->id}.widgets",
            3600,
            function () {
                return Widget::where('tenant_id', $this->tenant->id)
                    ->where('is_active', true)
                    ->orderBy('area')
                    ->orderBy('order')
                    ->get()
                    ->groupBy('area');
            }
        );
    }

    protected function getCategories()
    {
        return Cache::remember(
            "tenant.{$this->tenant->id}.categories",
            3600,
            function () {
                return Category::where('tenant_id', $this->tenant->id)
                    ->withCount('posts')
                    ->having('posts_count', '>', 0)
                    ->orderBy('name')
                    ->get();
            }
        );
    }

    protected function getTags()
    {
        return Cache::remember(
            "tenant.{$this->tenant->id}.tags",
            3600,
            function () {
                return Tag::where('tenant_id', $this->tenant->id)
                    ->withCount('posts')
                    ->having('posts_count', '>', 0)
                    ->orderBy('name')
                    ->get();
            }
        );
    }
}