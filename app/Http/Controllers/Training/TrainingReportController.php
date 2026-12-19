<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Services\Training\TrainingReportService;
use Illuminate\Http\Request;
use App\Models\Training\TrainingMaster;
use App\Models\User;
use App\Models\Department;


class TrainingReportController extends Controller
{


    protected $reportService;


    public function __construct(
        TrainingReportService $reportService
    )
    {

        $this->reportService = $reportService;

    }




    /**
     * Training Report Dashboard
     */
    public function index()
    {

        return view(
            'training.reports.index'
        );

    }







    /**
     * Training Completion Report
     */
    public function completion(Request $request)
    {


        $data = $this->reportService->completionReport(
            $request->all()
        );


        $trainings = TrainingMaster::all();


        $employees = User::all();



        return view(
            'training.reports.completion',
            compact(
                'data',
                'trainings',
                'employees'
            )
        );


    }







    /**
     * Training Compliance Report
     */
    public function compliance(Request $request)
    {


        $data = $this->reportService->complianceReport(
            $request->department_id
        );


        $departments = Department::all();



        return view(
            'training.reports.compliance',
            compact(
                'data',
                'departments'
            )
        );


    }







    /**
     * Employee Training History
     */
    public function employeeHistory(Request $request)
    {


        $data = [];



        if($request->employee_id)
        {

            $data = $this->reportService
                ->employeeHistory(
                    $request->employee_id
                );

        }



        $employees = User::all();



        return view(
            'training.reports.employee-history',
            compact(
                'data',
                'employees'
            )
        );


    }







    /**
     * Certificate Expiry Report
     */
    public function expiry(Request $request)
    {


        $days = $request->days ?? null;



        $data = $this->reportService
            ->expiryReport(
                $days
            );



        return view(
            'training.reports.expiry',
            compact(
                'data'
            )
        );


    }







    /**
     * Training Effectiveness Report
     */
    public function effectiveness(Request $request)
    {


        $data = $this->reportService
            ->effectivenessReport(
                $request->training_id
            );



        $trainings = TrainingMaster::all();



        return view(
            'training.reports.effectiveness',
            compact(
                'data',
                'trainings'
            )
        );


    }



}