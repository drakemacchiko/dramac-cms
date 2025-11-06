<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Post;
use Illuminate\Auth\Access\HandlesAuthorization;

class PostPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasAnyRole(['super_admin', 'tenant_admin', 'editor']);
    }

    public function view(User $user, Post $post)
    {
        return $user->tenant_id === $post->tenant_id || $user->hasRole('super_admin');
    }

    public function create(User $user)
    {
        return $user->hasAnyRole(['super_admin', 'tenant_admin', 'editor']);
    }

    public function update(User $user, Post $post)
    {
        // Authors can edit their own posts, admins can edit any in their tenant
        if ($user->hasRole('super_admin')) return true;
        if ($user->tenant_id !== $post->tenant_id) return false;
        
        return $user->hasRole('tenant_admin') || $post->author_id === $user->id;
    }

    public function delete(User $user, Post $post)
    {
        if ($user->hasRole('super_admin')) return true;
        if ($user->tenant_id !== $post->tenant_id) return false;
        
        return $user->hasRole('tenant_admin');
    }

    public function publish(User $user, Post $post)
    {
        if ($user->hasRole('super_admin')) return true;
        if ($user->tenant_id !== $post->tenant_id) return false;
        
        return $user->hasRole('tenant_admin');
    }
}