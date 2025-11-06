<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Tenant;
use Illuminate\Auth\Access\HandlesAuthorization;

class TenantPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasRole('super_admin');
    }

    public function view(User $user, Tenant $tenant)
    {
        return $user->tenant_id === $tenant->id || $user->hasRole('super_admin');
    }

    public function create(User $user)
    {
        return $user->hasRole('super_admin');
    }

    public function update(User $user, Tenant $tenant)
    {
        return $user->hasRole('super_admin');
    }

    public function delete(User $user, Tenant $tenant)
    {
        return $user->hasRole('super_admin');
    }

    public function manageUsers(User $user, Tenant $tenant)
    {
        return ($user->tenant_id === $tenant->id && $user->hasRole('tenant_admin')) 
               || $user->hasRole('super_admin');
    }
}