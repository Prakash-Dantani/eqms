<?php

namespace App\Helpers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthHelper
{
    public static function user(): ?User
    {
        return Auth::user();
    }

    public static function id(): ?int
    {
        return Auth::id();
    }

    public static function check(): bool
    {
        return Auth::check();
    }

    public static function hasPermission(string $permission): bool
    {
        $user = self::user();

        if ($user === null || !method_exists($user, 'hasPermission')) {
            return false;
        }

        return (bool) $user->hasPermission($permission);
    }

    public static function hasRole(string $role): bool
    {
        $user = self::user();

        if ($user === null || !method_exists($user, 'hasRole')) {
            return false;
        }

        return (bool) $user->hasRole($role);
    }
}