<?php

namespace App\Models\Training;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;


class TrainingSchedule extends Model
{


    protected $primaryKey =
    'training_schedule_id';



    protected $fillable = [

        'training_master_id',

        'schedule_title',

        'training_date',

        'start_time',

        'end_time',

        'training_mode',

        'location',

        'trainer_id',

        'max_participants',

        'status',

        'remarks',

        'created_by',

        'updated_by'

    ];




    public function trainingMaster()
    {

        return $this->belongsTo(

            TrainingMaster::class,

            'training_master_id'

        );

    }




    public function trainer()
    {

        return $this->belongsTo(

            User::class,

            'trainer_id'

        );

    }

    public function allocations()
    {

        return $this->hasMany(

            TrainingAllocation::class,

            'training_schedule_id'

        );

    }

    public function exams()
    {
        return $this->hasMany(
            TrainingExam::class,
            'training_schedule_id'
        );
    }


}