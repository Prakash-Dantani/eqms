<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;


class PermissionHelper
{


    public static function can($permission)
    {

        if (!Auth::check()) {

            return false;
        }


        return Auth::user()
            ->hasPermission($permission);
    }




    public static function role($role)
    {

        if (!Auth::check()) {

            return false;
        }


        return Auth::user()
            ->hasRole($role);
    }
}
