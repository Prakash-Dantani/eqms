<?php

namespace App\Models\Training;

use App\Models\User;
use App\Models\Department;
use Illuminate\Database\Eloquent\Model;

class TrainingMaster extends Model
{

    protected $primaryKey = 'training_master_id';


    protected $fillable = [

        'training_code',

        'training_name',

        'training_type_id',

        'department_id',

        'topic',

        'trainer_id',

        'duration_minutes',

        'frequency',

        'training_material',

        'questionnaire_id',

        'pass_percentage',

        'validity_days',

        'retraining_period_days',

        'description',

        'status',

        'is_active',

        'created_by',

        'updated_by'

    ];



    public function trainingType()
    {

        return $this->belongsTo(

            TrainingType::class,

            'training_type_id'

        );

    }



    public function department()
    {

        return $this->belongsTo(

            Department::class,

            'department_id'

        );

    }



    public function trainer()
    {

        return $this->belongsTo(

            User::class,

            'trainer_id'

        );

    }

    public function questions()
    {

        return $this->hasMany(

            TrainingQuestionnaireMapping::class,

            'training_master_id'

        );

    }

    public function questionnaires()
    {

        return $this->hasMany(

            TrainingQuestionnaire::class,

            'training_master_id'

        );

    }


}