<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TagController extends Controller
{
    public function __construct()
    {
        $this->middleware('throttle:60,1')->only(['index', 'show']);
    }

    /**
     * Display a listing of tags.
     */
    public function index(Request $request)
    {
        $tenant = $request->get('tenant');
        
        $tags = Cache::remember(
            "api:tags:tenant:{$tenant->id}",
            1800,
            function () use ($tenant) {
                return Tag::where('tenant_id', $tenant->id)
                    ->withCount('posts')
                    ->orderBy('name')
                    ->get();
            }
        );

        return TagResource::collection($tags);
    }

    /**
     * Display the specified tag.
     */
    public function show(Request $request, string $slug)
    {
        $tenant = $request->get('tenant');
        
        $tag = Cache::remember(
            "api:tag:tenant:{$tenant->id}:slug:{$slug}",
            1800,
            function () use ($tenant, $slug) {
                return Tag::where('tenant_id', $tenant->id)
                    ->where('slug', $slug)
                    ->withCount('posts')
                    ->firstOrFail();
            }
        );

        return new TagResource($tag);
    }
}