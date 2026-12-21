<?php

namespace App\Models\Training;


use App\Models\Training\TrainingMaster;
use Illuminate\Database\Eloquent\Model;


class TrainingRequirement extends Model
{

    protected $primaryKey='requirement_id';



    protected $fillable=[

        'training_master_id',

        'department_id',

        'employee_id',

        'requirement_type',

        'mandatory',

        'frequency',

        'validity_days',

        'status',

        'created_by',

        'updated_by'

    ];




    public function training()
    {

        return $this->belongsTo(

            TrainingMaster::class,

            'training_master_id'

        );

    }



}