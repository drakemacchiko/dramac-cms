<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
        $this->middleware('throttle:api')->only(['index', 'show']);
    }

    /**
     * Display a listing of posts.
     */
    public function index(Request $request)
    {
        $tenant = $request->get('tenant');
        
        $query = Post::where('tenant_id', $tenant->id)
            ->where('status', 'published')
            ->where('published_at', '<=', now());

        // Add search functionality
        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('excerpt', 'like', "%{$searchTerm}%")
                  ->orWhere('content', 'like', "%{$searchTerm}%");
            });
        }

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

        // Filter by author
        if ($request->has('author')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('id', $request->author);
            });
        }

        // Filter featured posts
        if ($request->has('featured') && $request->featured === 'true') {
            $query->where('is_featured', true);
        }

        $posts = $query->with(['user', 'categories', 'tags'])
            ->orderBy('published_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return PostResource::collection($posts);
    }

    /**
     * Display the specified post.
     */
    public function show(Request $request, $slug)
    {
        $tenant = $request->get('tenant');
        
        $post = Cache::remember(
            "api.tenant.{$tenant->id}.post.{$slug}",
            now()->addMinutes(30),
            fn() => Post::where('tenant_id', $tenant->id)
                ->where('slug', $slug)
                ->where('status', 'published')
                ->where('published_at', '<=', now())
                ->with(['user', 'categories', 'tags'])
                ->firstOrFail()
        );

        return new PostResource($post);
    }

    /**
     * Store a newly created post.
     */
    public function store(Request $request)
    {
        $tenant = $request->get('tenant');
        
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug,NULL,id,tenant_id,' . $tenant->id,
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'status' => 'in:draft,published,scheduled',
            'is_featured' => 'boolean',
            'reading_time' => 'nullable|integer|min:1',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|array',
            'featured_image' => 'nullable|string',
            'published_at' => 'nullable|date',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $post = Post::create([
            'tenant_id' => $tenant->id,
            'user_id' => auth()->id(),
            'title' => $request->title,
            'slug' => $request->slug,
            'content' => $request->content,
            'excerpt' => $request->excerpt,
            'status' => $request->status ?? 'draft',
            'is_featured' => $request->is_featured ?? false,
            'reading_time' => $request->reading_time,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords ? json_encode($request->meta_keywords) : null,
            'featured_image' => $request->featured_image,
            'published_at' => $request->published_at,
        ]);

        // Attach categories and tags
        if ($request->has('categories')) {
            $post->categories()->attach($request->categories);
        }
        
        if ($request->has('tags')) {
            $post->tags()->attach($request->tags);
        }

        // Load relationships for response
        $post->load(['user', 'categories', 'tags']);

        // Clear cache
        Cache::forget("tenant.{$tenant->id}.post.{$post->slug}");
        Cache::forget("api.tenant.{$tenant->id}.post.{$post->slug}");

        return new PostResource($post);
    }

    /**
     * Update the specified post.
     */
    public function update(Request $request, Post $post)
    {
        $tenant = $request->get('tenant');
        
        // Ensure post belongs to tenant
        if ($post->tenant_id !== $tenant->id) {
            abort(404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug,' . $post->id . ',id,tenant_id,' . $tenant->id,
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'status' => 'in:draft,published,scheduled',
            'is_featured' => 'boolean',
            'reading_time' => 'nullable|integer|min:1',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|array',
            'featured_image' => 'nullable|string',
            'published_at' => 'nullable|date',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $oldSlug = $post->slug;

        $post->update([
            'title' => $request->title,
            'slug' => $request->slug,
            'content' => $request->content,
            'excerpt' => $request->excerpt,
            'status' => $request->status,
            'is_featured' => $request->is_featured ?? false,
            'reading_time' => $request->reading_time,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords ? json_encode($request->meta_keywords) : null,
            'featured_image' => $request->featured_image,
            'published_at' => $request->published_at,
        ]);

        // Sync categories and tags
        if ($request->has('categories')) {
            $post->categories()->sync($request->categories);
        }
        
        if ($request->has('tags')) {
            $post->tags()->sync($request->tags);
        }

        // Load relationships for response
        $post->load(['user', 'categories', 'tags']);

        // Clear cache
        Cache::forget("tenant.{$tenant->id}.post.{$oldSlug}");
        Cache::forget("tenant.{$tenant->id}.post.{$post->slug}");
        Cache::forget("api.tenant.{$tenant->id}.post.{$oldSlug}");
        Cache::forget("api.tenant.{$tenant->id}.post.{$post->slug}");

        return new PostResource($post);
    }

    /**
     * Remove the specified post.
     */
    public function destroy(Request $request, Post $post)
    {
        $tenant = $request->get('tenant');
        
        // Ensure post belongs to tenant
        if ($post->tenant_id !== $tenant->id) {
            abort(404);
        }

        // Clear cache
        Cache::forget("tenant.{$tenant->id}.post.{$post->slug}");
        Cache::forget("api.tenant.{$tenant->id}.post.{$post->slug}");

        $post->delete();

        return response()->json(['message' => 'Post deleted successfully']);
    }
}