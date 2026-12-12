<?php

namespace App\Services\DMS;

use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RoleService
{
    /**
     * Get all roles with search & pagination
     */
    public function getAll(
        ?string $search = null,
        int $perPage = 10
    ): LengthAwarePaginator {

        return Role::query()

            ->when($search, function ($query) use ($search) {

                $query->where('role_name', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            })

            ->orderBy('role_name')

            ->paginate($perPage)

            ->withQueryString();
    }

    /**
     * Get active roles
     */
    public function getActive(): Collection
    {
        return Role::where('is_active', 1)
            ->orderBy('role_name')
            ->get();
    }

    /**
     * Get role by id
     */
    public function getById(int $id): Role
    {
        return Role::findOrFail($id);
    }

    /**
     * Create role
     */
    public function create(array $data): Role
    {
        DB::beginTransaction();

        try {

            $role = Role::create([

                'role_name'   => trim($data['role_name']),
                'description' => $data['description'] ?? null,
                'is_active'   => $data['is_active'] ?? 1

            ]);

            DB::commit();

            return $role;
        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Update role
     */
    public function update(
        int $id,
        array $data
    ): Role {

        DB::beginTransaction();

        try {

            $role = $this->getById($id);

            $role->update([

                'role_name'   => trim($data['role_name']),
                'description' => $data['description'] ?? null,
                'is_active'   => $data['is_active'] ?? 1

            ]);

            DB::commit();

            return $role;
        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Delete role
     */
    public function delete(int $id): bool
    {
        DB::beginTransaction();

        try {

            $role = $this->getById($id);

            // Remove permission mappings
            $role->permissions()->detach();

            // Remove user mappings
            $role->users()->detach();

            $role->delete();

            DB::commit();

            return true;
        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Assign permissions to role
     */
    public function assignPermissions(
        int $roleId,
        array $permissionIds
    ): bool {

        DB::beginTransaction();

        try {

            $role = $this->getById($roleId);

            $role->permissions()->sync($permissionIds);

            DB::commit();

            return true;
        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Add single permission
     */
    public function attachPermission(
        int $roleId,
        int $permissionId
    ): bool {

        $role = $this->getById($roleId);

        $role->permissions()->syncWithoutDetaching([
            $permissionId
        ]);

        return true;
    }

    /**
     * Remove permission
     */
    public function detachPermission(
        int $roleId,
        int $permissionId
    ): bool {

        $role = $this->getById($roleId);

        $role->permissions()->detach($permissionId);

        return true;
    }

    /**
     * Change status
     */
    public function changeStatus(
        int $id,
        bool $status
    ): bool {

        $role = $this->getById($id);

        $role->update([
            'is_active' => $status
        ]);

        return true;
    }

    /**
     * Check duplicate role
     */
    public function isDuplicate(
        string $roleName,
        ?int $ignoreId = null
    ): bool {

        return Role::when($ignoreId, function ($query) use ($ignoreId) {

            $query->where('role_id', '!=', $ignoreId);
        })

            ->where('role_name', trim($roleName))

            ->exists();
    }

    /**
     * Total roles
     */
    public function totalRoles(): int
    {
        return Role::count();
    }

    /**
     * Total active roles
     */
    public function totalActiveRoles(): int
    {
        return Role::where('is_active', 1)->count();
    }
}
