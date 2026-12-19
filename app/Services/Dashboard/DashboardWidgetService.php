<?php

namespace App\Services\Dashboard;

use App\Models\DashboardWidget;
use App\Models\Training\TrainingMaster;
use App\Models\Training\TrainingAllocation;
use App\Models\Training\TrainingCertificate;
use App\Models\Training\TrainingRequirement;
use App\Helpers\PermissionHelper;
use App\Models\Document;
use App\Models\DocumentWorkflow;

class DashboardWidgetService
{

    /**
     * Get all dashboard widgets and data
     */
    public function getWidgets()
    {
        
        return [

            'availableWidgets' => $this->getAvailableWidgets(),

            'trainingSummary' => $this->getTrainingSummary(),

            'trainingChart' => $this->getTrainingChart(),

            'dmsSummary' => $this->getDMSSummary(),

            'documentChart' => $this->getDocumentChart(),

        ];

     }

    /**
     * Get widgets allowed for logged in user
     */
    private function getAvailableWidgets()
    {
        return DashboardWidget::where('status', 'Active')
            ->get()
            ->filter(function ($widget) {

                return PermissionHelper::can($widget->permission_code);

            })
            ->pluck('widget_key')
            ->toArray();
    }

    /**
     * Training Dashboard Summary
     */
    private function getTrainingSummary()
    {

        $totalTraining = TrainingMaster::count();

        $activeRequirements = TrainingRequirement::where(
            'status',
            'Active'
        )->count();

        $completed = TrainingAllocation::where(
            'status',
            'Completed'
        )->count();

        $pending = TrainingAllocation::whereIn(
            'status',
            [
                'Pending',
                'Assigned',
                'In Progress'
            ]
        )->count();

        $failed = TrainingAllocation::where(
            'result',
            'Fail'
        )->count();

        $expired = TrainingCertificate::where(
                'status',
                'Generated'
            )
            ->whereNotNull('valid_until')
            ->whereDate(
                'valid_until',
                '<',
                now()
            )
            ->count();

        $compliance = $activeRequirements > 0
            ? round(($completed / $activeRequirements) * 100, 2)
            : 0;

        return [

            'total_training'      => $totalTraining,

            'active_requirements' => $activeRequirements,

            'completed'           => $completed,

            'pending'             => $pending,

            'failed'              => $failed,

            'expired'             => $expired,

            'compliance'          => $compliance

        ];
    }


    /**
     * DMS Dashboard Summary
     */
    private function getDMSSummary()
    {


        $totalDocuments = Document::count();



        $pendingApproval = DocumentWorkflow::where(
            'status',
            'Pending'
        )->count();



        $approvedDocuments = Document::where(
            'status',
            'Approved'
        )->count();



        $draftDocuments = Document::where(
            'status',
            'Draft'
        )->count();



        return [

            'total_documents' => $totalDocuments,


            'pending_approval' => $pendingApproval,


            'approved_documents' => $approvedDocuments,


            'draft_documents' => $draftDocuments,

        ];


    }


    /**
     * Training Status Chart Data
     */
    private function getTrainingChart()
    {

        $completed = TrainingAllocation::where(
            'status',
            'Completed'
        )->count();



        $pending = TrainingAllocation::whereIn(
            'status',
            [
                'Pending',
                'Assigned',
                'In Progress'
            ]
        )->count();



        $failed = TrainingAllocation::where(
            'result',
            'Fail'
        )->count();



        return [

            'labels' => [

                'Completed',

                'Pending',

                'Failed'

            ],


            'data' => [

                $completed,

                $pending,

                $failed

            ]

        ];

    }

    /**
     * Document Status Chart Data
     */
    private function getDocumentChart()
    {

        $draft = Document::where(
            'status',
            'Draft'
        )->count();



        $approved = Document::where(
            'status',
            'Approved'
        )->count();



        $pending = DocumentWorkflow::where(
            'status',
            'Pending'
        )->count();



        return [

            'labels' => [

                'Draft',

                'Approved',

                'Pending Approval'

            ],


            'data' => [

                $draft,

                $approved,

                $pending

            ]

        ];

    }
}