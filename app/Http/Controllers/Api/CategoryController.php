<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('throttle:60,1')->only(['index', 'show']);
    }

    /**
     * Display a listing of categories.
     */
    public function index(Request $request)
    {
        $tenant = $request->get('tenant');
        
        $categories = Cache::remember(
            "api:categories:tenant:{$tenant->id}",
            1800,
            function () use ($tenant) {
                return Category::where('tenant_id', $tenant->id)
                    ->withCount('posts')
                    ->orderBy('name')
                    ->get();
            }
        );

        return CategoryResource::collection($categories);
    }

    /**
     * Display the specified category.
     */
    public function show(Request $request, string $slug)
    {
        $tenant = $request->get('tenant');
        
        $category = Cache::remember(
            "api:category:tenant:{$tenant->id}:slug:{$slug}",
            1800,
            function () use ($tenant, $slug) {
                return Category::where('tenant_id', $tenant->id)
                    ->where('slug', $slug)
                    ->withCount('posts')
                    ->firstOrFail();
            }
        );

        return new CategoryResource($category);
    }
}