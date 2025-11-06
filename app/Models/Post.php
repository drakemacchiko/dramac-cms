<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id','author_id','title','slug','excerpt','content','meta_title','meta_description','status','published_at'
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class,'author_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'post_categories');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'post_tags');
    }
}
