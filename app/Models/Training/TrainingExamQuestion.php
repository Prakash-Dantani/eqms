<?php

namespace App\Models\Training;


use Illuminate\Database\Eloquent\Model;


class TrainingExamQuestion extends Model
{


    protected $primaryKey = 'exam_question_id';



    protected $fillable = [

        'exam_id',

        'question_id',

        'question_text',

        'question_type',

        'marks',

        'sequence_no'

    ];



    public function exam()
    {

        return $this->belongsTo(

            TrainingExam::class,

            'exam_id'

        );

    }


}