<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentWorkflow extends Model
{
    protected $fillable = [

        'document_id',

        'workflow_id',

        'current_step_id',

        'status',

        'assigned_to',

        'started_at',

        'completed_at',

    ];

    protected $casts = [

        'started_at' => 'datetime',

        'completed_at' => 'datetime',

    ];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function workflow()
    {
        return $this->belongsTo(Workflow::class);
    }

    public function currentStep()
    {
        return $this->belongsTo(WorkflowStep::class, 'current_step_id');
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
