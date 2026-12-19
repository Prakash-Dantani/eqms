<?php

namespace App\Services\Training;


use App\Models\Training\TrainingMaster;
use App\Models\Training\TrainingAllocation;
use App\Models\Training\TrainingCertificate;
use App\Models\Training\TrainingRequirement;
use App\Models\User;
use Illuminate\Support\Facades\DB;



class TrainingReportService
{


    /**
     * Training Completion Report
     */
    public function completionReport($filters = [])
    {


        $query = TrainingAllocation::with([

            'training',

            'employee',

            'schedule'

        ]);



        if(!empty($filters['employee_id']))
        {

            $query->where(
                'employee_id',
                $filters['employee_id']
            );

        }



        if(!empty($filters['training_id']))
        {

            $query->where(
                'training_id',
                $filters['training_id']
            );

        }



        if(!empty($filters['status']))
        {

            $query->where(
                'status',
                $filters['status']
            );

        }



        return $query
            ->latest()
            ->get();


    }







    /**
     * Training Compliance Report
     */
    public function complianceReport($departmentId = null)
    {


        $query = TrainingRequirement::with([

            'training',

            'employee'

        ]);



        if($departmentId)
        {

            $query->where(
                'department_id',
                $departmentId
            );

        }



        $requirements = $query->get();



        $total = $requirements->count();



        $completed = TrainingAllocation::where(
            'status',
            'Completed'
        )
        ->when(
            $departmentId,
            function($q) use($departmentId){

                $q->whereHas(
                    'employee',
                    function($emp) use($departmentId){

                        $emp->where(
                            'department_id',
                            $departmentId
                        );

                    }
                );

            }
        )
        ->count();



        $pending = $total - $completed;



        $percentage = $total > 0

            ? round(
                ($completed / $total) * 100,
                2
            )

            : 0;



        return [

            'total' => $total,

            'completed' => $completed,

            'pending' => $pending,

            'percentage' => $percentage,

            'data' => $requirements

        ];


    }








    /**
     * Employee Training History
     */
    public function employeeHistory($employeeId)
    {


        return TrainingAllocation::with([

            'training',

            'schedule',

            'certificate'

        ])
        ->where(
            'employee_id',
            $employeeId
        )
        ->latest()
        ->get();


    }








    /**
     * Training Expiry Report
     */
    public function expiryReport($days = null)
    {


        $query = TrainingCertificate::with([

            'employee',

            'allocation.training'

        ]);



        if($days)
        {

            $query->whereDate(
                'valid_until',
                '<=',
                now()->addDays($days)
            );

        }
        else
        {

            $query->whereDate(
                'valid_until',
                '<',
                now()
            );

        }



        return $query
            ->orderBy(
                'valid_until'
            )
            ->get();


    }








    /**
     * Training Effectiveness Report
     */
    public function effectivenessReport($trainingId = null)
    {


        $query = TrainingAllocation::with([

            'training',

            'examAttempts'

        ])
        ->where(
            'status',
            'Completed'
        );



        if($trainingId)
        {

            $query->where(
                'training_id',
                $trainingId
            );

        }



        $records = $query->get();



        $total = $records
            ->flatMap(function($allocation){

                return $allocation->examAttempts;

            })
            ->count();



        $passed = $records
            ->flatMap(function($allocation){

                return $allocation->examAttempts;

            })
            ->where('result','Pass')
            ->count();



        $averageScore = $records
                ->flatMap(function($allocation){

                    return $allocation->examAttempts;

                })
                ->whereNotNull('score')
                ->avg('score');



        return [

            'total_participants' => $total,

            'passed' => $passed,

            'failed' => $total - $passed,

            'pass_percentage' => $total > 0

                ? round(
                    ($passed / $total) * 100,
                    2
                )

                : 0,


            'average_score' => round(
                $averageScore ?? 0,
                2
            ),


            'data' => $records

        ];


    }




}