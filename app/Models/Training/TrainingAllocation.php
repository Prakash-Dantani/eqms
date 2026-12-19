<?php

namespace App\Models\Training;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class TrainingAllocation extends Model
{


    protected $primaryKey =
    'training_allocation_id';



    protected $fillable = [


        'training_schedule_id',

        'employee_id',

        'allocation_date',

        'status',

        'attendance_status',

        'completion_date',

        'score',

        'result',

        'remarks',

        'created_by',

        'updated_by'


    ];





    public function schedule()
    {

        return $this->belongsTo(

            TrainingSchedule::class,

            'training_schedule_id'

        );

    }






    public function employee()
    {

        return $this->belongsTo(

            User::class,

            'employee_id'

        );

    }

    public function examAttempts()
    {
        return $this->hasMany(
            TrainingExamAttempt::class,
            'training_allocation_id'
        );
    }

    public function certificate()
    {
        return $this->hasOne(
            TrainingCertificate::class,
            'training_allocation_id'
        );
    }

    public function training()
    {
        return $this->belongsTo(
            TrainingMaster::class,
            'training_id'
        );
    }
}