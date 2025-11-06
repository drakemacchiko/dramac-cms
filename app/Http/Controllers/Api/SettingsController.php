<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingsResource;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('throttle:60,1')->only(['index']);
    }

    /**
     * Get public site settings.
     */
    public function index(Request $request)
    {
        $tenant = $request->get('tenant');
        
        $settings = Cache::remember(
            "api:settings:tenant:{$tenant->id}",
            3600,
            function () use ($tenant) {
                return Setting::where('tenant_id', $tenant->id)
                    ->where('is_public', true)
                    ->get();
            }
        );

        return new SettingsResource($settings);
    }
}