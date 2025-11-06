<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PageResource;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
        $this->middleware('throttle:api')->only(['index', 'show']);
    }

    /**
     * Display a listing of pages.
     */
    public function index(Request $request)
    {
        $tenant = $request->get('tenant');
        
        $query = Page::where('tenant_id', $tenant->id)
            ->where('status', 'published');

        // Add search functionality
        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('content', 'like', "%{$searchTerm}%");
            });
        }

        // Add parent filter
        if ($request->has('parent_id')) {
            $query->where('parent_id', $request->parent_id);
        }

        // Add template filter
        if ($request->has('template')) {
            $query->where('template', $request->template);
        }

        $pages = $query->with(['parent', 'children'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return PageResource::collection($pages);
    }

    /**
     * Display the specified page.
     */
    public function show(Request $request, $slug)
    {
        $tenant = $request->get('tenant');
        
        $page = Cache::remember(
            "api.tenant.{$tenant->id}.page.{$slug}",
            now()->addMinutes(30),
            fn() => Page::where('tenant_id', $tenant->id)
                ->where('slug', $slug)
                ->where('status', 'published')
                ->with(['parent', 'children'])
                ->firstOrFail()
        );

        return new PageResource($page);
    }

    /**
     * Store a newly created page.
     */
    public function store(Request $request)
    {
        $tenant = $request->get('tenant');
        
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug,NULL,id,tenant_id,' . $tenant->id,
            'content' => 'required|string',
            'status' => 'in:draft,published,scheduled',
            'template' => 'nullable|string|max:50',
            'parent_id' => 'nullable|exists:pages,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|array',
            'featured_image' => 'nullable|string',
            'published_at' => 'nullable|date',
        ]);

        $page = Page::create([
            'tenant_id' => $tenant->id,
            'user_id' => auth()->id(),
            'title' => $request->title,
            'slug' => $request->slug,
            'content' => $request->content,
            'excerpt' => $request->excerpt,
            'status' => $request->status ?? 'draft',
            'template' => $request->template,
            'parent_id' => $request->parent_id,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords ? json_encode($request->meta_keywords) : null,
            'featured_image' => $request->featured_image,
            'published_at' => $request->published_at,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        // Clear cache
        Cache::forget("tenant.{$tenant->id}.page.{$page->slug}");
        Cache::forget("api.tenant.{$tenant->id}.page.{$page->slug}");

        return new PageResource($page);
    }

    /**
     * Update the specified page.
     */
    public function update(Request $request, Page $page)
    {
        $tenant = $request->get('tenant');
        
        // Ensure page belongs to tenant
        if ($page->tenant_id !== $tenant->id) {
            abort(404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug,' . $page->id . ',id,tenant_id,' . $tenant->id,
            'content' => 'required|string',
            'status' => 'in:draft,published,scheduled',
            'template' => 'nullable|string|max:50',
            'parent_id' => 'nullable|exists:pages,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|array',
            'featured_image' => 'nullable|string',
            'published_at' => 'nullable|date',
        ]);

        $oldSlug = $page->slug;

        $page->update([
            'title' => $request->title,
            'slug' => $request->slug,
            'content' => $request->content,
            'excerpt' => $request->excerpt,
            'status' => $request->status,
            'template' => $request->template,
            'parent_id' => $request->parent_id,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords ? json_encode($request->meta_keywords) : null,
            'featured_image' => $request->featured_image,
            'published_at' => $request->published_at,
            'sort_order' => $request->sort_order ?? $page->sort_order,
        ]);

        // Clear cache
        Cache::forget("tenant.{$tenant->id}.page.{$oldSlug}");
        Cache::forget("tenant.{$tenant->id}.page.{$page->slug}");
        Cache::forget("api.tenant.{$tenant->id}.page.{$oldSlug}");
        Cache::forget("api.tenant.{$tenant->id}.page.{$page->slug}");

        return new PageResource($page);
    }

    /**
     * Remove the specified page.
     */
    public function destroy(Request $request, Page $page)
    {
        $tenant = $request->get('tenant');
        
        // Ensure page belongs to tenant
        if ($page->tenant_id !== $tenant->id) {
            abort(404);
        }

        // Clear cache
        Cache::forget("tenant.{$tenant->id}.page.{$page->slug}");
        Cache::forget("api.tenant.{$tenant->id}.page.{$page->slug}");

        $page->delete();

        return response()->json(['message' => 'Page deleted successfully']);
    }

    /**
     * Get page hierarchy.
     */
    public function hierarchy(Request $request)
    {
        $tenant = $request->get('tenant');
        
        $pages = Cache::remember(
            "api.tenant.{$tenant->id}.page.hierarchy",
            now()->addHours(1),
            fn() => Page::where('tenant_id', $tenant->id)
                ->where('status', 'published')
                ->whereNull('parent_id')
                ->with('children.children')
                ->orderBy('sort_order')
                ->orderBy('title')
                ->get()
        );

        return PageResource::collection($pages);
    }
}