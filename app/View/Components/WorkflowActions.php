<?php

namespace App\View\Components;

use App\Models\Document;
use App\Services\DMS\WorkflowPermissionService;
use Illuminate\View\Component;

class WorkflowActions extends Component
{

    public Document $document;


    public function __construct(
        Document $document
    )
    {
        $this->document = $document;
    }


    public function render()
    {
        return view(
            'components.workflow-actions'
        );
    }


}