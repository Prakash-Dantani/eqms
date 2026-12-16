<?php

namespace App\Models\Training;


use Illuminate\Database\Eloquent\Model;



class TrainingQuestionOption extends Model
{


    protected $primaryKey =
    'option_id';



    protected $fillable=[


        'question_id',

        'option_text',

        'is_correct',

        'sort_order'


    ];




    public function question()
    {

        return $this->belongsTo(

            TrainingQuestion::class,

            'question_id'

        );

    }



}