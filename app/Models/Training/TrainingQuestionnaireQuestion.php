<?php

namespace App\Models\Training;


use Illuminate\Database\Eloquent\Model;



class TrainingQuestionnaireQuestion extends Model
{


    protected $primaryKey =
    'questionnaire_question_id';



    protected $fillable = [


        'questionnaire_id',

        'question_id',

        'sequence_no',

        'marks',

        'is_mandatory',

        'created_by'


    ];





    public function questionnaire()
    {

        return $this->belongsTo(

            TrainingQuestionnaire::class,

            'questionnaire_id'

        );

    }







    public function question()
    {

        return $this->belongsTo(

            TrainingQuestion::class,

            'question_id'

        );

    }



}