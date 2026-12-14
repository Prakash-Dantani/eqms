<?php

namespace App\Services\DMS;

use App\Models\Document;
use App\Models\DocumentWorkflow;
use App\Models\Workflow;
use App\Models\WorkflowStep;
use Illuminate\Support\Facades\DB;
use App\Services\DMS\DocumentService;
use App\Services\DMS\AuditLogService;




class DocumentWorkflowService
{
    protected DocumentService $documentService;
    protected AuditLogService $auditLogService;

    public function __construct(DocumentService $documentService, AuditLogService $auditLogService)
    {
        $this->documentService = $documentService;
        $this->auditLogService = $auditLogService;
    }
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
        DB::beginTransaction();
        try {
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

            // Audit
            $version = $document->currentVersion;
            // $this->auditLogService->createAuditLog(
            //     $document->id,
            //     $version->id,
            //     'Forward Next',
            //     'Document Forwarded Next.'
            // );

            $this->auditLogService->log(
                documentId: $document->id,
                documentVersionId : $version->id,
                action: 'CREATEd',
                description: 'Document created',
                newData: $document->toArray()
            );


            DB::commit();
        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }


    /**
     * Send document back.
     */
    public function movePrevious(Document $document): void
    {
        DB::beginTransaction();
        try {
            $workflow = $document->workflow;
            $documentWorkflow = $document->documentWorkflow;


            $previous = WorkflowStep::where('workflow_id', $workflow->id)
                ->where(
                    'step_no',
                    '<',
                    $documentWorkflow->current_step_id
                )
                ->orderByDesc('step_no')
                ->first();


            if (!$previous) {
                return;
            }

            $documentWorkflow->update([

                'current_step_id' => $previous->id,

                'status_name' => $previous->step_name,
                'status' => $previous->step_no,

                'assigned_to' => null

            ]);

            $document->update([
                'current_step_id' => $previous->id,
                'current_status' => $previous->step_name,

            ]);


            $version = $document->currentVersion;
            // $this->auditLogService->createAuditLog(
            //     $document->id,
            //     $version->id,
            //     'Forward Back',
            //     'Document Forwarded Back.'
            // );

            $this->auditLogService->log(
                documentId: $document->id,
                documentVersionId : $version->id,
                action: 'UPDATED',
                description: 'Document updated',
                oldData: $oldDocument,
                newData: $document->toArray()
            );

            DB::commit();
        } catch (\Exception $e) {
            dd($e);
            DB::rollBack();

            throw $e;
        }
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