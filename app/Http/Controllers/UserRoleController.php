<?php

namespace App\Http\Controllers;


use App\Services\DMS\UserRoleService;
use Illuminate\Http\Request;



class UserRoleController extends Controller
{


    protected UserRoleService $userRoleService;



    public function __construct(
        UserRoleService $userRoleService
    ) {

        $this->userRoleService = $userRoleService;
    }





    /**
     * User List With Assigned Roles
     */
    public function index(Request $request)
    {


        $users = $this->userRoleService
            ->getUsers(
                $request->search
            );
        // $users = $users->data;
        // echo "<pre>";
        // dd($users->toArray());

        return view(
            'rbac.user_roles.index',
            compact('users')
        );
    }





    /**
     * Assign Role Page
     */
    public function assign($id)
    {


        $user = $this->userRoleService
            ->getUser($id);



        $roles = $this->userRoleService
            ->getRoles();



        $assignedRoles = $user
                            ->roles()
                            ->select('roles.role_id')
                            ->pluck('roles.role_id')
                            ->toArray();



        return view(
            'rbac.user_roles.assign',
            compact(
                'user',
                'roles',
                'assignedRoles'
            )
        );


    }





    /**
     * Store User Roles
     */
    public function store(
        Request $request,
        $id
    ) {


        $request->validate([


            'roles' => [

                'nullable',
                'array'

            ],


            'roles.*' => [

                'exists:roles,role_id'

            ]


        ]);





        $this->userRoleService
            ->assignRoles(

                $id,

                $request->roles ?? []

            );





        SessionMessage(

            'success',

            'User roles assigned successfully.'

        );





        return redirect()
            ->route(
                'user-roles.index'
            );
    }





    /**
     * Remove User Role
     */
    public function removeRole(
        $userId,
        $roleId
    ) {


        $this->userRoleService
            ->removeRole(
                $userId,
                $roleId
            );




        SessionMessage(

            'success',

            'Role removed successfully.'

        );



        return back();
    }





    /**
     * User Permission Preview
     */
    public function permissions($id)
    {


        $user = $this->userRoleService
            ->getUser($id);



        $permissions =
            $this->userRoleService
            ->getUserPermissions($id);





        return view(

            'rbac.user_roles.permissions',

            compact(
                'user',
                'permissions'
            )

        );
    }
}