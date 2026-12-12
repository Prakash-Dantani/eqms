<?php

namespace App\Services\DMS;


use App\Models\Permission;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;



class PermissionService
{


    /**
     * Get Permission List
     */
    public function getAll(
        ?string $search = null,
        int $perPage = 10
    ): LengthAwarePaginator {


        return Permission::query()

            ->when($search, function ($query) use ($search) {

                $query->where(
                    'permission_name',
                    'LIKE',
                    "%{$search}%"
                )
                    ->orWhere(
                        'module',
                        'LIKE',
                        "%{$search}%"
                    );
            })


            ->orderBy('module')

            ->orderBy('permission_name')

            ->paginate($perPage)

            ->withQueryString();
    }



    /**
     * Get Single Permission
     */
    public function find($id)
    {

        return Permission::findOrFail($id);
    }




    /**
     * Create Permission
     */
    public function create(array $data)
    {


        DB::beginTransaction();


        try {


            $permission = Permission::create([


                'permission_name' =>
                trim($data['permission_name']),


                'module' =>
                trim($data['module']),


                'description' =>
                $data['description'] ?? null,


            ]);



            DB::commit();


            return $permission;
        } catch (\Exception $e) {


            DB::rollBack();

            throw $e;
        }
    }





    /**
     * Update Permission
     */
    public function update(
        $id,
        array $data
    ) {


        DB::beginTransaction();


        try {


            $permission =
                $this->find($id);



            $permission->update([


                'permission_name' =>
                trim($data['permission_name']),


                'module' =>
                trim($data['module']),


                'description' =>
                $data['description'] ?? null,


            ]);



            DB::commit();



            return $permission;
        } catch (\Exception $e) {


            DB::rollBack();

            throw $e;
        }
    }





    /**
     * Delete Permission
     */
    public function delete($id)
    {


        DB::beginTransaction();


        try {


            $permission =
                $this->find($id);



            // remove role mapping

            $permission
                ->roles()
                ->detach();



            $permission->delete();



            DB::commit();


            return true;
        } catch (\Exception $e) {


            DB::rollBack();


            throw $e;
        }
    }
}
