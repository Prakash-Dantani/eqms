<?php

namespace App\Services\Training;


use App\Services\Training\TrainingReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TrainingReportExport;


class TrainingReportExportService
{


    protected $reportService;


    public function __construct(
        TrainingReportService $reportService
    )
    {

        $this->reportService = $reportService;

    }



    public function exportExcel($type,$filters=[])
    {


        $data = $this->getReportData(
            $type,
            $filters
        );


        return Excel::download(
            new TrainingReportExport($data),
            $type.'.xlsx'
        );


    }




    public function exportPdf($type,$filters=[])
    {


        $data = $this->getReportData(
            $type,
            $filters
        );


        $pdf = Pdf::loadView(
            'training.reports.export.pdf',
            [
                'data'=>$data,
                'type'=>$type
            ]
        );


        return $pdf->download(
            $type.'.pdf'
        );


    }





    private function getReportData($type,$filters)
    {


        switch($type)
        {


            case 'completion':

                return $this->reportService
                    ->completionReport($filters);



            case 'compliance':

                return $this->reportService
                    ->complianceReport(
                        $filters['department_id'] ?? null
                    );



            case 'employee-history':

                return $this->reportService
                    ->employeeHistory(
                        $filters['employee_id']
                    );



            case 'expiry':

                return $this->reportService
                    ->expiryReport(
                        $filters['days'] ?? null
                    );



            case 'effectiveness':

                return $this->reportService
                    ->effectivenessReport(
                        $filters['training_id'] ?? null
                    );



            default:

                return [];

        }


    }



}