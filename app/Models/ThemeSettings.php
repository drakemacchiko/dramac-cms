<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThemeSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'theme_name',
        'primary_color',
        'secondary_color',
        'accent_color',
        'font_family',
        'header_style',
        'sidebar_position',
        'logo_url',
        'favicon_url',
        'custom_css',
        'settings'
    ];

    protected $casts = [
        'settings' => 'array'
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function getColorScheme(): array
    {
        return [
            'primary' => $this->primary_color ?? '#3b82f6',
            'secondary' => $this->secondary_color ?? '#6b7280',
            'accent' => $this->accent_color ?? '#f59e0b'
        ];
    }

    public function getFontSettings(): array
    {
        return [
            'family' => $this->font_family ?? 'Inter',
            'sizes' => $this->settings['font_sizes'] ?? [
                'base' => '16px',
                'lg' => '18px',
                'xl' => '20px'
            ]
        ];
    }

    public function getLayoutSettings(): array
    {
        return [
            'header_style' => $this->header_style ?? 'default',
            'sidebar_position' => $this->sidebar_position ?? 'right',
            'container_width' => $this->settings['container_width'] ?? 'max-w-7xl'
        ];
    }
}