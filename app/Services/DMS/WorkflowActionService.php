<?php

namespace App\Services\DMS;

use App\Models\Document;
use App\Models\DocumentWorkflow;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WorkflowActionService
{
    /**
     * Workflow Sequence
     */
    private array $workflow = [

        'Draft',

        'Author Review',

        'QA Review',

        'Department Review',

        'Final Review',

        'Approval',

        'Electronic Signature',

        'Effective',

        'Controlled Issuance',

        'Periodic Review',

        'Revision',

        'Obsolete'
    ];

    /**
     * Get Next Stage
     */
    public function nextStage(string $currentStage): ?string
    {
        $index = array_search(
            $currentStage,
            $this->workflow
        );

        if ($index === false) {
            return null;
        }

        return $this->workflow[$index + 1] ?? null;
    }

    /**
     * Get Previous Stage
     */
    public function previousStage(string $currentStage): ?string
    {
        $index = array_search(
            $currentStage,
            $this->workflow
        );

        if ($index === false || $index == 0) {
            return null;
        }

        return $this->workflow[$index - 1];
    }

    /**
     * Submit To Next Stage
     */
    public function submit(
        int $documentId,
        int $assignedTo,
        ?string $remarks = null
    ): bool {

        DB::beginTransaction();

        try {

            $document = Document::findOrFail(
                $documentId
            );

            /*
            |--------------------------------------------------------------------------
            | Find Current Workflow
            |--------------------------------------------------------------------------
            */

            $currentWorkflow = DocumentWorkflow::where(
                'document_id',
                $documentId
            )

            ->where(
                'status',
                'Pending'
            )

            ->latest()

            ->first();

            /*
            |--------------------------------------------------------------------------
            | First Submission
            |--------------------------------------------------------------------------
            */

            if (!$currentWorkflow) {

                $currentStage = 'Draft';

            } else {

                /*
                 * Complete Current Workflow
                 */

                $currentWorkflow->status = 'Completed';

                $currentWorkflow->completed_by = Auth::id();

                $currentWorkflow->completed_at = now();

                $currentWorkflow->save();

                $currentStage = $currentWorkflow->stage;
            }

            /*
            |--------------------------------------------------------------------------
            | Get Next Stage
            |--------------------------------------------------------------------------
            */

            $nextStage = $this->nextStage(
                $currentStage
            );

            if (!$nextStage) {

                throw new \Exception(
                    'Workflow finished.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Create New Workflow
            |--------------------------------------------------------------------------
            */

            DocumentWorkflow::create([

                'document_id' => $documentId,

                'stage' => $nextStage,

                'assigned_to' => $assignedTo,

                'status' => 'Pending',

                'remarks' => $remarks,

                'created_by' => Auth::id()

            ]);

            /*
            |--------------------------------------------------------------------------
            | Update Document Status
            |--------------------------------------------------------------------------
            */

            $document->status = $nextStage;

            $document->save();

            DB::commit();

            return true;

        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Reject Workflow
     */
    public function reject(
        int $documentId,
        ?string $remarks = null
    ): bool {

        DB::beginTransaction();

        try {

            $workflow = DocumentWorkflow::where(
                'document_id',
                $documentId
            )

            ->where(
                'status',
                'Pending'
            )

            ->latest()

            ->firstOrFail();

            $workflow->status = 'Rejected';

            $workflow->remarks = $remarks;

            $workflow->completed_by = Auth::id();

            $workflow->completed_at = now();

            $workflow->save();

            $document = Document::findOrFail(
                $documentId
            );

            $document->status = 'Revision';

            $document->save();

            DB::commit();

            return true;

        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Approve Current Stage
     */
    public function approve(
        int $documentId,
        int $nextUser,
        ?string $remarks = null
    ): bool {

        return $this->submit(

            $documentId,

            $nextUser,

            $remarks

        );
    }

}