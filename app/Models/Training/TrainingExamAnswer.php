<?php

namespace App\Models\Training;


use Illuminate\Database\Eloquent\Model;


class TrainingExamAnswer extends Model
{


    protected $primaryKey = 'answer_id';



    protected $fillable = [

        'attempt_id',

        'exam_question_id',

        'answer',

        'is_correct',

        'marks_obtained'

    ];



    public function attempt()
    {

        return $this->belongsTo(

            TrainingExamAttempt::class,

            'attempt_id'

        );

    }


}