<?php

namespace App\Services\DMS;


use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;


class UserRoleService
{


    /**
     * Get all users
     */
    public function getUsers(
        ?string $search = null
    ) {

        $aa = User::query()

            ->when($search, function ($query) use ($search) {

                $query->where(
                    'name',
                    'LIKE',
                    "%{$search}%"
                )
                    ->orWhere(
                        'email',
                        'LIKE',
                        "%{$search}%"
                    );
            })

            ->with('roles')

            ->paginate(10)

            ->withQueryString();
        // dd($aa);
            return $aa;
    }




    /**
     * Get User
     */
    public function getUser($id)
    {

        return User::with('roles')
            ->findOrFail($id);
    }





    /**
     * Get All Roles
     */
    public function getRoles()
    {

        return Role::where(
            'is_active',
            1
        )
            ->orderBy('role_name')
            ->get();
    }





    /**
     * Assign Roles
     */
    public function assignRoles(
        int $userId,
        array $roles
    ) {


        DB::beginTransaction();


        try {


            $user = User::findOrFail(
                $userId
            );



            /*
             * Sync will:
             * - Add new roles
             * - Remove unchecked roles
             */

            $user->roles()
                ->sync($roles);



            DB::commit();



            return true;
        } catch (\Exception $e) {


            DB::rollBack();


            throw $e;
        }
    }





    /**
     * Remove Single Role
     */
    public function removeRole(
        int $userId,
        int $roleId
    ) {


        $user = User::findOrFail(
            $userId
        );



        $user->roles()
            ->detach($roleId);



        return true;
    }





    /**
     * Get User Permissions
     */
    public function getUserPermissions(
        int $userId
    ) {


        $user = User::findOrFail(
            $userId
        );



        return $user
            ->permissions()
            ->get();
    }
}