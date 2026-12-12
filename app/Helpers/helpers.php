<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

if (!function_exists('canPermission')) {

    function canPermission(string $permission): bool
    {
        if (!Auth::check()) {
            return false;
        }

        /** @var User $user */
        $user = Auth::user();

        return $user->hasPermission($permission);
    }
}

if (!function_exists('hasRole')) {

    function hasRole(string $role): bool
    {
        if (!Auth::check()) {
            return false;
        }

        /** @var User $user */
        $user = Auth::user();

        return $user->hasRole($role);
    }
}
