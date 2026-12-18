<?php

namespace App\Models\Training;


use Illuminate\Database\Eloquent\Model;



class TrainingQuestion extends Model
{


    protected $primaryKey =
    'question_id';



    protected $fillable=[


        'question_text',

        'question_type',

        'image_path',

        'correct_answer',

        'marks',

        'is_active',

        'created_by',

        'updated_by'


    ];




    public function options()
    {

        return $this->hasMany(

            TrainingQuestionOption::class,

            'question_id'

        )

        ->orderBy(

            'sort_order'

        );

    }

    public function questionnaireMappings()
    {

        return $this->hasMany(

            TrainingQuestionnaireQuestion::class,

            'question_id'

        );

    }



}