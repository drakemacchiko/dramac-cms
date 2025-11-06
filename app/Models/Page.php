<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'title',
        'slug',
        'content',
        'excerpt',
        'status',
        'template',
        'parent_id',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'featured_image',
        'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'meta_keywords' => 'array',
        'sort_order' => 'integer',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(Page::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Page::class, 'parent_id')->orderBy('sort_order')->orderBy('title');
    }

    public function descendants()
    {
        return $this->children()->with('descendants');
    }

    public function ancestors()
    {
        return $this->parent()->with('ancestors');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getUrlAttribute()
    {
        return route('frontend.page', [
            'tenant' => $this->tenant->slug,
            'slug' => $this->slug
        ]);
    }

    public function getBreadcrumbsAttribute()
    {
        $breadcrumbs = collect();
        $current = $this;

        while ($current) {
            $breadcrumbs->prepend([
                'title' => $current->title,
                'url' => $current->url
            ]);
            $current = $current->parent;
        }

        return $breadcrumbs;
    }
}
