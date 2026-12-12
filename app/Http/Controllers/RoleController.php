<?php

namespace App\Http\Controllers;

use App\Services\DMS\RoleService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;


class RoleController extends Controller
{

    protected RoleService $roleService;


    public function __construct(
        RoleService $roleService
    ) {

        $this->roleService = $roleService;
    }



    /**
     * Role List
     */
    public function index(Request $request)
    {

        $roles = $this->roleService->getAll(
            $request->search,
            10
        );


        return view(
            'rbac.roles.index',
            compact('roles')
        );
    }




    /**
     * Create Role Page
     */
    public function create()
    {

        return view(
            'rbac.roles.create'
        );
    }




    /**
     * Store Role
     */
    public function store(Request $request)
    {


        $validator = Validator::make(
            $request->all(),
            [

                'role_name' => [
                    'required',
                    'string',
                    'max:100',
                    'unique:roles,role_name'
                ],


                'description' => [
                    'nullable',
                    'string',
                    'max:255'
                ],


                'is_active' => [
                    'nullable',
                    'boolean'
                ]

            ]
        );


        if ($validator->fails()) {

            return back()
                ->withErrors($validator)
                ->withInput();
        }



        $this->roleService->create(
            $request->all()
        );


        SessionMessage(
            'success',
            'Role created successfully.'
        );


        return redirect()
            ->route('roles.index');
    }




    /**
     * Edit Role
     */
    public function edit($id)
    {

        $role = $this->roleService->getById($id);


        return view(
            'rbac.roles.edit',
            compact('role')
        );
    }




    /**
     * Update Role
     */
    public function update(
        Request $request,
        $id
    ) {


        $validator = Validator::make(
            $request->all(),
            [

                'role_name' => [

                    'required',
                    'string',
                    'max:100',

                    Rule::unique(
                        'roles',
                        'role_name'
                    )
                        ->ignore(
                            $id,
                            'role_id'
                        )

                ],


                'description' => [
                    'nullable',
                    'string',
                    'max:255'
                ],


                'is_active' => [
                    'nullable',
                    'boolean'
                ]

            ]
        );



        if ($validator->fails()) {

            return back()
                ->withErrors($validator)
                ->withInput();
        }



        $this->roleService->update(
            $id,
            $request->all()
        );



        SessionMessage(
            'success',
            'Role updated successfully.'
        );



        return redirect()
            ->route('roles.index');
    }





    /**
     * Delete Role
     */
    public function destroy($id)
    {

        $this->roleService->delete($id);



        SessionMessage(
            'success',
            'Role deleted successfully.'
        );



        return redirect()
            ->route('roles.index');
    }




    /**
     * Active / Inactive
     */
    public function status(
        Request $request,
        $id
    ) {


        $this->roleService->changeStatus(
            $id,
            $request->status
        );


        SessionMessage(
            'success',
            'Role status updated.'
        );


        return back();
    }




    /**
     * Assign Permissions Page
     */
    /* public function permissions($id)
    {

        $role = $this->roleService
            ->getById($id);


        return view(
            'rbac.roles.permissions',
            compact('role')
        );
    } */





    /**
     * Save Permissions
     */
    public function assignPermissions(
        Request $request,
        $id
    ) {


        $request->validate([

            'permissions' => [
                'nullable',
                'array'
            ]

        ]);



        $this->roleService
            ->assignPermissions(
                $id,
                $request->permissions ?? []
            );



        SessionMessage(
            'success',
            'Permissions assigned successfully.'
        );



        return redirect()
            ->route(
                'roles.index'
            );
    }

    /**
     * Assign Permissions Page
     */
    public function permissions($id)
    {


        $role = $this->roleService
            ->getById($id);


        $permissions = \App\Models\Permission::orderBy('module')
            ->orderBy('permission_name')
            ->get();



        $assignedPermissions = $role
            ->permissions()
            ->pluck('role_permissions.permission_id')
            ->toArray();



        return view(
            'rbac.roles.permissions',
            compact(
                'role',
                'permissions',
                'assignedPermissions'
            )
        );
    }
}
