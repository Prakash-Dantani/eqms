<?php

namespace App\Services\Training;


use App\Models\Training\TrainingMaster;
use App\Models\Training\TrainingAllocation;
use App\Models\Training\TrainingCertificate;
use App\Models\Training\TrainingRequirement;



class TrainingDashboardService
{


    /**
     * Training Dashboard Summary
     */
    public function summary()
    {


        return [


            'total_training'=>

                TrainingMaster::count(),



            'total_requirements'=>

                TrainingRequirement::where(

                    'status',

                    'Active'

                )->count(),




            'completed'=>

                TrainingAllocation::where(

                    'status',

                    'Completed'

                )->count(),




            'pending'=>

                TrainingAllocation::whereIn(

                    'status',

                    [

                        'Pending',

                        'Assigned',

                        'In Progress'

                    ]

                )->count(),





            'expired'=>

                TrainingCertificate::where(

                    'status',

                    'Generated'

                )
                ->whereNotNull(

                    'valid_until'

                )
                ->whereDate(

                    'valid_until',

                    '<',

                    now()

                )
                ->count()



        ];



    }







    /**
     * Monthly Training Count
     */
    public function monthlyTraining()
    {


        return TrainingAllocation::selectRaw(

            "MONTH(created_at) month, COUNT(*) total"

        )
        ->groupBy(

            'month'

        )
        ->orderBy(

            'month'

        )
        ->get();


    }



}