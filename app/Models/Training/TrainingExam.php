<?php

namespace App\Models\Training;

use Illuminate\Database\Eloquent\Model;

class TrainingExam extends Model
{
    protected $primaryKey='exam_id';

    protected $fillable=[
        'training_schedule_id',
        'questionnaire_id',
        'exam_code',
        'exam_name',
        'exam_type',
        'duration_minutes',
        'total_marks',
        'pass_percentage',
        'max_attempts',
        'allow_retest',
        'random_question_order',
        'random_option_order',
        'status',
        'published_by',
        'published_at',
        'created_by',
        'updated_by'
    ];

    public function schedule()
    {
        return $this->belongsTo(
            TrainingSchedule::class,
            'training_schedule_id'
        );
    }

    public function questionnaire()
    {
        return $this->belongsTo(
            TrainingQuestionnaire::class,
            'questionnaire_id'
        );
    }

    public function questions()
    {
        return $this->hasMany(
            TrainingExamQuestion::class,
            'exam_id'
        );
    }

    public function attempts()
    {
        return $this->hasMany(
            TrainingExamAttempt::class,
            'exam_id'
        );
    }
}