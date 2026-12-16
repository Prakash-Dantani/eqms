<?php

namespace App\Services\Training;


use App\Models\Training\TrainingSchedule;
use Illuminate\Support\Facades\Auth;
use App\Models\Training\TrainingMaster;
use App\Models\User;


class TrainingScheduleService
{


    public function getAll($search=null)
    {

        return TrainingSchedule::with([

            'trainingMaster',

            'trainer'

        ])

        ->when(
            $search,
            function($q) use($search){

                $q->where(

                    'schedule_title',

                    'LIKE',

                    "%{$search}%"

                );

            }
        )


        ->orderBy(

            'training_date',

            'DESC'

        )

        ->paginate(10)

        ->withQueryString();


    }






    public function create(array $data)
    {

        $data['created_by']=Auth::id();


        return TrainingSchedule::create($data);

    }





    public function getById($id)
    {

        return TrainingSchedule::with([

            'trainingMaster',

            'trainer'

        ])

        ->findOrFail($id);

    }







    public function update($id,array $data)
    {

        $schedule=$this->getById($id);


        $data['updated_by']=Auth::id();


        $schedule->update($data);


        return $schedule;

    }






    public function delete($id)
    {

        return $this->getById($id)->delete();

    }







    public function changeStatus(
        $id,
        $status
    )
    {

        $schedule=$this->getById($id);


        $schedule->update([

            'status'=>$status,

            'updated_by'=>Auth::id()

        ]);


        return $schedule;

    }






    public function dropdownData()
    {

        return [

            'trainingMasters'=>

            TrainingMaster::where(
                'is_active',
                1
            )
            ->get(),



            'trainers'=>

            User::where(
                'status',
                1
            )
            ->get()

        ];

    }



}