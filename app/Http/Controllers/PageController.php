<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;

class PageController extends Controller
{
    public function show(Request $request, $slug = null)
    {
        $tenant = app(\App\Models\Tenant::class);

        $page = Page::where('tenant_id', $tenant->id)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('page.show', compact('page'));
    }
}
