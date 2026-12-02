<?php

namespace App\Services\DMS;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DepartmentService
{
    public function getAll()
    {
        return Department::latest('id')->paginate(10);
    }

    public function find(int $id): Department
    {
        return Department::findOrFail($id);
    }

    public function store(Request $request): Department
    {
        DB::beginTransaction();

        try {

            $department = Department::create([

                'department_name' => $request->department_name,

                'department_code' => $request->department_code,

                'description' => $request->description,

                'status' => $request->status,

            ]);

            DB::commit();

            return $department;
        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    public function update(Request $request, int $id): Department
    {
        DB::beginTransaction();

        try {

            $department = Department::findOrFail($id);

            $department->update([

                'department_name' => $request->department_name,

                'department_code' => $request->department_code,

                'description' => $request->description,

                'status' => $request->status,

            ]);

            DB::commit();

            return $department;
        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    public function destroy(int $id): bool
    {
        DB::beginTransaction();

        try {

            Department::findOrFail($id)->delete();

            DB::commit();

            return true;
        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }
}
