<?php

namespace App\Http\Controllers\Training;


use App\Http\Controllers\Controller;
use App\Services\Training\TrainingReportExportService;
use Illuminate\Http\Request;


class TrainingReportExportController extends Controller
{


protected $exportService;


public function __construct(
    TrainingReportExportService $exportService
)
{

    $this->exportService=$exportService;

}



public function excel(
    Request $request,
    $type
)
{


    abort_unless(
        \App\Helpers\PermissionHelper::can(
            'training-report.export'
        ),
        403
    );


    return $this->exportService
        ->exportExcel(
            $type,
            $request->all()
        );


}




public function pdf(
    Request $request,
    $type
)
{


    abort_unless(
        \App\Helpers\PermissionHelper::can(
            'training-report.export'
        ),
        403
    );


    return $this->exportService
        ->exportPdf(
            $type,
            $request->all()
        );


}



}