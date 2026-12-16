<?php

namespace App\Services\DMS;

use App\Models\Document;
use App\Models\DocumentWorkflow;
use Illuminate\Support\Facades\Auth;


class WorkflowPermissionService
{

    protected function user()
    {
        return Auth::user();
    }


    protected function currentWorkflow(Document $document)
    {
        return DocumentWorkflow::where(
                'document_id',
                $document->document_id
            )
            ->where(
                'status',
                'Pending'
            )
            ->latest('workflow_id')
            ->first();
    }



    protected function isAdmin(): bool
    {
        return $this->user()
            &&
            $this->user()->hasRole('Administrator');
    }



    protected function isCreator(Document $document): bool
    {
        return $this->user()
            &&
            $document->created_by == $this->user()->id;
    }




    /**
     * View Document
     */
    public function canView(Document $document): bool
    {

        if($this->isAdmin()){

            return true;

        }


        if($this->isCreator($document)){

            return true;

        }


        $workflow = $this->currentWorkflow($document);


        if(
            $workflow
            &&
            $workflow->assigned_to == Auth::id()
        ){

            return true;

        }


        return false;

    }




    /**
     * Edit Document
     */
    public function canEdit(Document $document): bool
    {

        if(!$this->isCreator($document)){

            return false;

        }


        return in_array(
            $document->status,
            [
                'Draft',
                'Revision'
            ]
        );

    }




    /**
     * Submit
     */
    public function canSubmit(Document $document): bool
    {

        return $this->canEdit($document);

    }




    /**
     * Review
     */
    public function canReview(Document $document): bool
    {

        $workflow = $this->currentWorkflow($document);


        return $workflow
            &&
            $workflow->assigned_to == Auth::id();

    }




    /**
     * Approve
     */
    public function canApprove(Document $document): bool
    {

        return $this->canReview($document);

    }




    /**
     * Reject
     */
    public function canReject(Document $document): bool
    {

        return $this->canReview($document);

    }



    /**
     * Revision
     */
    public function canCreateRevision(Document $document): bool
    {

        return in_array(
            $document->status,
            [
                'Effective',
                'Periodic Review'
            ]
        );

    }


}