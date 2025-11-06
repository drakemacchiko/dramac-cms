<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NavigationMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class NavigationController extends Controller
{
    public function __construct()
    {
        $this->middleware('throttle:60,1');
    }

    /**
     * Get navigation menus.
     */
    public function index(Request $request)
    {
        $tenant = $request->get('tenant');
        $location = $request->get('location', 'header');
        
        $navigation = Cache::remember(
            "api:navigation:tenant:{$tenant->id}:location:{$location}",
            3600,
            function () use ($tenant, $location) {
                return NavigationMenu::where('tenant_id', $tenant->id)
                    ->where('location', $location)
                    ->where('is_active', true)
                    ->with(['items' => function ($query) {
                        $query->where('is_active', true)
                              ->with(['children' => function ($q) {
                                  $q->where('is_active', true)->orderBy('order');
                              }])
                              ->orderBy('order');
                    }])
                    ->first();
            }
        );

        if (!$navigation) {
            return response()->json([
                'data' => []
            ]);
        }

        return response()->json([
            'data' => [
                'id' => $navigation->id,
                'name' => $navigation->name,
                'location' => $navigation->location,
                'items' => $this->formatMenuItems($navigation->items)
            ]
        ]);
    }

    protected function formatMenuItems($items)
    {
        return $items->map(function ($item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'url' => $item->url,
                'type' => $item->type,
                'css_class' => $item->css_class,
                'children' => $this->formatMenuItems($item->children)
            ];
        });
    }
}