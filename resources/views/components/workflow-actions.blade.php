@php

use App\Services\DMS\WorkflowPermissionService;

$permissionService =
app(WorkflowPermissionService::class);

@endphp


<div class="d-flex gap-2">


    {{-- Edit --}}

    @if($permissionService->canEdit($document))


    <a href="{{ route('document-edit',$document->id) }}" class="btn btn-sm btn-warning">
        <i class="bi bi-pencil"></i>
    </a>

    @endif



    {{-- Submit --}}

    @if($permissionService->canSubmit($document))
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#submitModal">
        Submit
    </button>
    @endif




    {{-- Review --}}

    @if($permissionService->canReview($document))
    <button class="btn btn-success">Review</button>
    @endif




    {{-- Approve --}}

    @if($permissionService->canApprove($document))
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#approveModal">
        Approve
    </button>


    @endif




    {{-- Reject --}}

    @if(
    $permissionService->canReject($document)
    )


    <button class="btn btn-danger">


        Reject


    </button>


    @endif




    {{-- Revision --}}

    @if(
    $permissionService->canCreateRevision($document)
    )


    <a href="#" class="btn btn-dark">


        Create Revision


    </a>


    @endif


</div>