<?php

namespace App\Models\Training;

use Illuminate\Database\Eloquent\Model;

class TrainingExamAttempt extends Model
{
    protected $primaryKey='attempt_id';

    protected $fillable=[
        'exam_id',
        'training_allocation_id',
        'attempt_no',
        'start_time',
        'end_time',
        'total_marks',
        'obtained_marks',
        'percentage',
        'result',
        'status',
        'created_by',
        'updated_by'
    ];

    public function exam()
    {
        return $this->belongsTo(
            TrainingExam::class,
            'exam_id'
        );
    }

    public function allocation()
    {
        return $this->belongsTo(
            TrainingAllocation::class,
            'training_allocation_id'
        );
    }

    public function answers()
    {
        return $this->hasMany(
            TrainingExamAnswer::class,
            'attempt_id'
        );
    }
}