<?php

namespace App\Services\Training;


use App\Models\Training\TrainingRequirement;
use App\Models\Training\TrainingAllocation;
use App\Models\Training\TrainingCertificate;
use App\Models\Training\TrainingMaster;


use Illuminate\Support\Facades\DB;



class TrainingMatrixService
{


    /**
     * Employee Training Matrix
     */
    public function employeeMatrix($employeeId = null)
    {


        $query = TrainingRequirement::with([

            'training'

        ])
        ->where(
            'status',
            'Active'
        );



        if($employeeId)
        {

            $query->where(function($q) use($employeeId){


                $q->where(

                    'employee_id',

                    $employeeId

                )
                ->orWhereNull(
                    'employee_id'
                );


            });


        }



        $requirements=$query->get();



        $matrix=[];



        foreach($requirements as $requirement)
        {


            $matrix[]=[


                'training_id'=>

                    $requirement->training_master_id,


                'training_name'=>

                    $requirement->training->training_name ?? '-',


                'status'=>

                    $this->getEmployeeTrainingStatus(

                        $employeeId,

                        $requirement->training_master_id

                    )

            ];


        }



        return $matrix;


    }









    /**
     * Training Status
     */
    public function getEmployeeTrainingStatus(
        $employeeId,
        $trainingId
    )
    {


        $allocation = TrainingAllocation::where(

            'employee_id',

            $employeeId

        )
        ->whereHas('schedule',function($q) use($trainingId){


            $q->where(

                'training_master_id',

                $trainingId

            );


        })
        ->latest()
        ->first();





        if(!$allocation)
        {

            return 'Pending';

        }





        if(
            $allocation->attendance_status
            !=
            'Present'
        )
        {

            return 'Pending';

        }





        if(
            $allocation->result
            ==
            'Pass'
        )
        {

            $certificate = TrainingCertificate::where(

                'training_allocation_id',

                $allocation->training_allocation_id

            )
            ->where(

                'status',

                'Generated'

            )
            ->first();




            if($certificate)
            {

                if(
                    $certificate->valid_until
                    &&
                    now()->gt(
                        $certificate->valid_until
                    )
                )
                {

                    return 'Expired';

                }


                return 'Completed';


            }


        }



        return 'Failed';


    }









    /**
     * Department Compliance
     */
    public function departmentCompliance(
        $departmentId
    )
    {


        $requirements=

        TrainingRequirement::with('training')

        ->where(

            'department_id',

            $departmentId

        )
        ->where(

            'status',

            'Active'

        )
        ->get();



        $total=count($requirements);



        $completed=0;



        foreach($requirements as $requirement)
        {


            $allocation=

            TrainingAllocation::whereHas(

                'schedule',

                function($q) use($requirement){


                    $q->where(

                        'training_master_id',

                        $requirement->training_master_id

                    );


                }

            )
            ->where(

                'status',

                'Completed'

            )
            ->count();




            if($allocation>0)
            {

                $completed++;

            }


        }






        return [

            'total'=>$total,

            'completed'=>$completed,

            'pending'=>$total-$completed,

            'percentage'=>

                $total > 0

                ?

                round(

                    ($completed/$total)*100,

                    2

                )

                :

                0

        ];


    }









    /**
     * Pending Training Report
     */
    public function pendingTrainings()
    {


        return TrainingRequirement::with(

            'training'

        )
        ->where(

            'status',

            'Active'

        )
        ->whereDoesntHave(

            'training.allocations'

        )
        ->get();


    }









    /**
     * Expired Certificates
     */
    public function expiredTrainings()
    {


        return TrainingCertificate::with(

            'allocation'

        )
        ->whereNotNull(

            'valid_until'

        )
        ->whereDate(

            'valid_until',

            '<',

            now()

        )
        ->where(

            'status',

            'Generated'

        )
        ->get();


    }




}