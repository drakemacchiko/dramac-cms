<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Page;
use Illuminate\Auth\Access\HandlesAuthorization;

class PagePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasRole(['super_admin','tenant_admin','editor']);
    }

    public function view(User $user, Page $page)
    {
        return $user->tenant_id === $page->tenant_id || $user->hasRole('super_admin');
    }

    public function create(User $user)
    {
        return $user->hasRole(['super_admin','tenant_admin','editor']);
    }

    public function update(User $user, Page $page)
    {
        return ($user->tenant_id === $page->tenant_id && $user->hasAnyRole(['tenant_admin','editor'])) || $user->hasRole('super_admin');
    }

    public function delete(User $user, Page $page)
    {
        return ($user->tenant_id === $page->tenant_id && $user->hasRole('tenant_admin')) || $user->hasRole('super_admin');
    }
}
