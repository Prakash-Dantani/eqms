<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class WorkflowRolePermission extends Model
{

    protected $table = 'workflow_role_permissions';



    protected $fillable = [

        'workflow_step_id',

        'role_id',

        'can_view',

        'can_forward',

        'can_reject',

        'can_approve',

        'can_sign'

    ];
}
