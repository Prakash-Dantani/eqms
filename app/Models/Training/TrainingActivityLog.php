<?php

namespace App\Models\Training;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class TrainingActivityLog extends Model
{

    protected $primaryKey = 'activity_log_id';


    protected $fillable = [

        'module',

        'reference_type',

        'reference_id',

        'action',

        'description',

        'old_data',

        'new_data',

        'performed_by',

        'ip_address',

        'user_agent'

    ];



    protected $casts = [

        'old_data'=>'array',

        'new_data'=>'array'

    ];



    public function user()
    {

        return $this->belongsTo(
            User::class,
            'performed_by'
        );

    }

}