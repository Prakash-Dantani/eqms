<?php

namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class CheckPermission
{


    public function handle(
        Request $request,
        Closure $next,
        $permission
    ) {
        // echo "<pre>";
        // dd(Auth::user());

        if (!Auth::check()) {
            abort(403);
        }

        $user = Auth::user();

        if (
            !$user
            || !method_exists($user, 'hasPermission')
            || !$user->{'hasPermission'}($permission)
        ) {
            abort(403);
        }


        return $next($request);
    }
}