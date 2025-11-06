<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactFormSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_form_id',
        'data',
        'ip_address',
        'user_agent',
        'is_read',
        'is_spam'
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'is_spam' => 'boolean'
    ];

    public function form(): BelongsTo
    {
        return $this->belongsTo(ContactForm::class, 'contact_form_id');
    }

    public function getFormattedData(): array
    {
        $formatted = [];
        $data = $this->data ?? [];
        $formFields = $this->form->fields ?? [];

        foreach ($data as $key => $value) {
            $fieldConfig = collect($formFields)->firstWhere('name', $key);
            $label = $fieldConfig['label'] ?? ucfirst(str_replace('_', ' ', $key));
            $formatted[$label] = $value;
        }

        return $formatted;
    }
}