<?php

namespace App\Services\DMS;


use App\Models\User;
use App\Models\Role;
use App\Models\Permission;



class RbacService
{


    /*
    |--------------------------------------------------------------------------
    | Assign Role To User
    |--------------------------------------------------------------------------
    */

    public function assignRole(
        $userId,
        $roleId
    ) {

        $user = User::findOrFail($userId);


        $user->roles()->syncWithoutDetaching([
            $roleId
        ]);


        return true;
    }




    /*
    |--------------------------------------------------------------------------
    | Remove Role
    |--------------------------------------------------------------------------
    */

    public function removeRole(
        $userId,
        $roleId
    ) {

        $user = User::findOrFail($userId);


        $user->roles()->detach($roleId);


        return true;
    }




    /*
    |--------------------------------------------------------------------------
    | Assign Permission To Role
    |--------------------------------------------------------------------------
    */

    public function assignPermission(
        $roleId,
        $permissionId
    ) {

        $role = Role::findOrFail($roleId);


        $role->permissions()
            ->syncWithoutDetaching([
                $permissionId
            ]);


        return true;
    }




    /*
    |--------------------------------------------------------------------------
    | Check Permission
    |--------------------------------------------------------------------------
    */

    public function checkPermission(
        $userId,
        $permission
    ) {

        $user = User::find($userId);


        if (!$user) {
            return false;
        }


        return $user->hasPermission($permission);
    }




    /*
    |--------------------------------------------------------------------------
    | Get User Permissions
    |--------------------------------------------------------------------------
    */

    public function getUserPermissions($userId)
    {

        return Permission::whereHas(

            'roles.users',

            function ($query) use ($userId) {

                $query->where(
                    'users.id',
                    $userId
                );
            }

        )->get();
    }
}
