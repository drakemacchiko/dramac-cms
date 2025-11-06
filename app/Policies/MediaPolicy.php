<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Media;
use Illuminate\Auth\Access\HandlesAuthorization;

class MediaPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasAnyRole(['super_admin', 'tenant_admin', 'editor']);
    }

    public function view(User $user, Media $media)
    {
        return $user->tenant_id === $media->tenant_id || $user->hasRole('super_admin');
    }

    public function create(User $user)
    {
        return $user->hasAnyRole(['super_admin', 'tenant_admin', 'editor']);
    }

    public function update(User $user, Media $media)
    {
        return ($user->tenant_id === $media->tenant_id && $user->hasAnyRole(['tenant_admin', 'editor'])) 
               || $user->hasRole('super_admin');
    }

    public function delete(User $user, Media $media)
    {
        return ($user->tenant_id === $media->tenant_id && $user->hasRole('tenant_admin')) 
               || $user->hasRole('super_admin');
    }
}