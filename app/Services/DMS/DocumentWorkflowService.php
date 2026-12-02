<?php

namespace App\Services\DMS;

use App\Models\Document;
use App\Models\DocumentWorkflow;
use App\Models\Workflow;
use App\Models\WorkflowStep;

class DocumentWorkflowService
{
    /**
     * Create workflow after document creation.
     */
    public function create(Document $document): DocumentWorkflow
    {
        $workflow = Workflow::where('status', 1)->firstOrFail();

        $firstStep = WorkflowStep::where('workflow_id', $workflow->id)
            ->orderBy('step_no')
            ->firstOrFail();

        return DocumentWorkflow::create([

            'document_id'      => $document->id,

            'workflow_id'      => $workflow->id,

            'current_step_id'  => $firstStep->id,

            'status_name'      => $firstStep->step_name,
            'status'           => $firstStep->step_no,

            'assigned_to'      => null,

            'started_at'       => now()

        ]);
    }

    /**
     * Move document to next workflow step.
     */
    public function moveNext(Document $document): void
    {
        $workflow = $document->workflow;
        $documentWorkflow = $document->documentWorkflow;

        // echo "<pre>";
        // dd($workflow->toArray());
        $next = WorkflowStep::where('workflow_id', $workflow->id)
            ->where(
                'step_no',
                '>',
                $documentWorkflow->current_step_id
            )
            ->orderBy('step_no')
            ->first();
        // dd($next);
        if (!$next) {
            return;
        }

        $documentWorkflow->update([

            'current_step_id' => $next->id,

            'status_name' => $next->step_name,
            'status' => $next->step_no,

            'assigned_to' => null

        ]);

        $document->update([
            'current_step_id' => $next->id,
            'current_status' => $next->step_name,

        ]);
    }


    /**
     * Send document back.
     */
    public function movePrevious(Document $document): void
    {
        $workflow = $document->workflow;

        $previous = WorkflowStep::where('workflow_id', $workflow->workflow_id)
            ->where(
                'step_no',
                '<',
                $workflow->currentStep->step_no
            )
            ->orderByDesc('step_no')
            ->first();

        if (!$previous) {
            return;
        }

        $workflow->update([

            'current_step_id' => $previous->id,

            'status' => $previous->step_name,

            'assigned_to' => null

        ]);
    }

    /**
     * Complete workflow.
     */
    public function complete(Document $document): void
    {
        $document->workflow->update([

            'status' => 'Completed',

            'completed_at' => now()

        ]);
    }
}
