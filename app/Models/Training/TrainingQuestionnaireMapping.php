<?php

namespace App\Models\Training;


use Illuminate\Database\Eloquent\Model;



class TrainingQuestionnaireMapping extends Model
{


    protected $primaryKey =
    'mapping_id';



    protected $fillable=[


        'training_master_id',

        'question_id',

        'sequence_no',

        'created_by'


    ];





    public function question()
    {

        return $this->belongsTo(

            TrainingQuestion::class,

            'question_id'

        );

    }





    public function training()
    {

        return $this->belongsTo(

            TrainingMaster::class,

            'training_master_id'

        );

    }


}