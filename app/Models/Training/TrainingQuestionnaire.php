<?php

namespace App\Models\Training;


use Illuminate\Database\Eloquent\Model;



class TrainingQuestionnaire extends Model
{


    protected $primaryKey = 'questionnaire_id';



    protected $fillable = [


        'training_master_id',

        'questionnaire_code',

        'questionnaire_name',

        'version_no',

        'pass_percentage',

        'total_marks',

        'effective_from',

        'effective_to',

        'status',

        'remarks',

        'approved_by',

        'approved_at',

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







    public function questions()
    {

        return $this->hasMany(

            TrainingQuestionnaireQuestion::class,

            'questionnaire_id'

        )

        ->orderBy(

            'sequence_no'

        );

    }


}