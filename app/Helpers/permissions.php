<?php

use Illuminate\Support\Facades\Auth;

/**
 * Check if logged-in user has given role(s).
 */
function user_has_role(string|array $roles): bool
{
    $user = Auth::user();
    if (! $user) {
        return false;
    }

    $roles = (array) $roles;

    return in_array($user->role, $roles, true);
}

/**
 * Get permissions for a user's role.
 * You can pull from DB or config; here we hardcode for demo.
 */
function user_permissions(): array
{
    $user = Auth::user();
    if (! $user) {
        return [];
    }

    return match ($user->role) {
        'admin'  => ['manage-users', 'edit-posts', 'delete-posts'],
        'editor' => ['edit-posts'],
        'user'   => [],
        default  => [],
    };
}

/**
 * Check if user has permission(s)
 */
function user_has_permission(string|array $permissions): bool
{
    $userPerms = user_permissions();
    $permissions = (array) $permissions;

    foreach ($permissions as $perm) {
        if (in_array($perm, $userPerms, true)) {
            return true;
        }
    }

    return false;
}
