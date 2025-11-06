<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NavigationItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'parent_id',
        'title',
        'url',
        'type',
        'target_id',
        'target_type',
        'css_class',
        'order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(NavigationMenu::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(NavigationItem::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(NavigationItem::class, 'parent_id')
                    ->orderBy('order');
    }

    public function target()
    {
        if ($this->target_type && $this->target_id) {
            return $this->morphTo('target', 'target_type', 'target_id');
        }
        return null;
    }

    public function getUrlAttribute($value)
    {
        if ($value) {
            return $value;
        }

        // Generate URL based on target
        if ($this->target_type === 'App\\Models\\Page' && $this->target_id) {
            $page = Page::find($this->target_id);
            return $page ? route('frontend.page', $page->slug) : '#';
        }

        if ($this->target_type === 'App\\Models\\Post' && $this->target_id) {
            $post = Post::find($this->target_id);
            return $post ? route('frontend.post', $post->slug) : '#';
        }

        return '#';
    }
}