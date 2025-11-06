<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Widget extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'area',
        'type',
        'title',
        'content',
        'settings',
        'order',
        'is_active'
    ];

    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean'
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function render(): string
    {
        $viewName = "widgets.{$this->type}";
        
        if (view()->exists($viewName)) {
            return view($viewName, [
                'widget' => $this,
                'title' => $this->title,
                'content' => $this->content,
                'settings' => $this->settings ?? []
            ])->render();
        }

        return view('widgets.default', [
            'widget' => $this,
            'title' => $this->title,
            'content' => $this->content
        ])->render();
    }
}