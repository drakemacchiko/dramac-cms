<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContactForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'slug',
        'title',
        'description',
        'fields',
        'settings',
        'notification_email',
        'success_message',
        'is_active'
    ];

    protected $casts = [
        'fields' => 'array',
        'settings' => 'array',
        'is_active' => 'boolean'
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(ContactFormSubmission::class);
    }

    public function getRequiredFields(): array
    {
        return collect($this->fields ?? [])->where('required', true)->keys()->toArray();
    }

    public function hasRecaptcha(): bool
    {
        return ($this->settings['recaptcha_enabled'] ?? false) && !empty($this->settings['recaptcha_site_key']);
    }
}