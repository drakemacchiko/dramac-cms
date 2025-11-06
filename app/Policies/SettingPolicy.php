<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Auth\Access\HandlesAuthorization;

class SettingPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasAnyRole(['super_admin', 'tenant_admin']);
    }

    public function view(User $user, Setting $setting)
    {
        return $user->tenant_id === $setting->tenant_id || $user->hasRole('super_admin');
    }

    public function create(User $user)
    {
        return $user->hasAnyRole(['super_admin', 'tenant_admin']);
    }

    public function update(User $user, Setting $setting)
    {
        return ($user->tenant_id === $setting->tenant_id && $user->hasRole('tenant_admin')) 
               || $user->hasRole('super_admin');
    }

    public function delete(User $user, Setting $setting)
    {
        return ($user->tenant_id === $setting->tenant_id && $user->hasRole('tenant_admin')) 
               || $user->hasRole('super_admin');
    }
}