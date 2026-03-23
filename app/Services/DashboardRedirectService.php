<?php

namespace App\Services;

use App\Models\User;

class DashboardRedirectService
{
    /**
     * Get the correct dashboard route for a user based on their role
     */
    public static function getDashboardRouteForUser(User $user): string
    {
        // Use direct database query to avoid relationship issues
        $role = \App\Models\Role::find($user->role_id);
        $roleSlug = $role ? $role->slug : 'student';
        
        return match($roleSlug) {
            'admin' => 'zenithalms.tenant.dashboard.admin',
            'instructor' => 'zenithalms.tenant.dashboard.instructor',
            'student' => 'zenithalms.tenant.dashboard.student',
            'organization_admin' => 'zenithalms.tenant.dashboard.organization',
            default => 'zenithalms.tenant.dashboard.student',
        };
    }
    
    /**
     * Get the dashboard URL for a user
     */
    public static function getDashboardUrlForUser(User $user): string
    {
        return route(self::getDashboardRouteForUser($user));
    }
}
