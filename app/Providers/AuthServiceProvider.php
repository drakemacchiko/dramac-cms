<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Page;
use App\Models\Post;
use App\Models\Media;
use App\Models\Setting;
use App\Models\Tenant;
use App\Policies\PagePolicy;
use App\Policies\PostPolicy;
use App\Policies\MediaPolicy;
use App\Policies\SettingPolicy;
use App\Policies\TenantPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Page::class => PagePolicy::class,
        Post::class => PostPolicy::class,
        Media::class => MediaPolicy::class,
        Setting::class => SettingPolicy::class,
        Tenant::class => TenantPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Additional gates can be registered here
    }
}
