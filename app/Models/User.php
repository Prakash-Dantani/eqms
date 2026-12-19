<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;


class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | User Roles
    |--------------------------------------------------------------------------
    */

    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'user_roles',
            'user_id',
            'role_id'
        );
    }



    /*
    |--------------------------------------------------------------------------
    | Check User Role
    |--------------------------------------------------------------------------
    */

    public function hasRole($roleName)
    {

        return $this->roles()
            ->where('role_name', $roleName)
            ->exists();
    }



    /*
    |--------------------------------------------------------------------------
    | Check Permission
    |--------------------------------------------------------------------------
    */

    /* public function hasPermission($permissionName)
    {

        return $this->roles()
            ->whereHas(
                'permissions',
                function ($query) use ($permissionName) {

                    $query->where(
                        'permission_name',
                        $permissionName
                    );
                }
            )
            ->exists();
    } */

    public function hasPermission($permissionName)
    {

        return $this->roles
            ->flatMap(function ($role) {

                return $role->permissions;
            })
            ->contains(
                'permission_name',
                $permissionName
            );
    }




    /*
    |--------------------------------------------------------------------------
    | Get All Permissions
    |--------------------------------------------------------------------------
    */

    public function permissions()
    {
        return Permission::query()
            ->whereHas('roles', function ($query) {
                $query->whereHas('users', function ($q) {
                    $q->where('users.id', $this->id);
                });
            });
    }
}