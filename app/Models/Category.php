<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['tenant_id', 'name', 'slug', 'description'];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function posts()
    {
        return $this->belongsToMany(Post::class, 'post_categories');
    }
}