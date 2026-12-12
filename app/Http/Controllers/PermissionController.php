<?php

namespace App\Http\Controllers;


use App\Services\DMS\PermissionService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;



class PermissionController extends Controller
{


    protected PermissionService $permissionService;



    public function __construct(
        PermissionService $permissionService
    ) {

        $this->permissionService =
            $permissionService;
    }




    /**
     * List
     */
    public function index(Request $request)
    {


        $permissions =
            $this->permissionService->getAll(
                $request->search,
                10
            );


        return view(
            'rbac.permissions.index',
            compact('permissions')
        );
    }





    /**
     * Create Page
     */
    public function create()
    {

        return view(
            'rbac.permissions.create'
        );
    }





    /**
     * Store
     */
    public function store(Request $request)
    {


        $request->validate([


            'permission_name' => [
                'required',
                'max:150',
                'unique:permissions,permission_name'
            ],


            'module' => [
                'required',
                'max:100'
            ],


            'description' => [
                'nullable',
                'max:255'
            ]


        ]);



        $this->permissionService
            ->create(
                $request->all()
            );



        SessionMessage(
            'success',
            'Permission created successfully.'
        );



        return redirect()
            ->route('permissions.index');
    }





    /**
     * Edit
     */
    public function edit($id)
    {


        $permission =
            $this->permissionService
            ->find($id);



        return view(
            'rbac.permissions.edit',
            compact('permission')
        );
    }





    /**
     * Update
     */
    public function update(
        Request $request,
        $id
    ) {


        $request->validate([


            'permission_name' => [

                'required',

                Rule::unique(
                    'permissions',
                    'permission_name'
                )
                    ->ignore(
                        $id,
                        'permission_id'
                    )

            ],


            'module' => [
                'required'
            ]


        ]);




        $this->permissionService
            ->update(
                $id,
                $request->all()
            );



        SessionMessage(
            'success',
            'Permission updated successfully.'
        );



        return redirect()
            ->route('permissions.index');
    }





    /**
     * Delete
     */
    public function destroy($id)
    {


        $this->permissionService
            ->delete($id);



        SessionMessage(
            'success',
            'Permission deleted successfully.'
        );



        return back();
    }
}
