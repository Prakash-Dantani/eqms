<?php

namespace App\Http\Controllers\Training;


use App\Http\Controllers\Controller;
use App\Services\Training\TrainingScheduleService;
use App\Services\Training\TrainingActivityLogService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class TrainingScheduleController extends Controller
{


    protected TrainingScheduleService $service;


    protected TrainingActivityLogService $activityLog;



    public function __construct(

        TrainingScheduleService $service,

        TrainingActivityLogService $activityLog

    )
    {

        $this->service = $service;

        $this->activityLog = $activityLog;

    }





    /**
     * Listing
     */
    public function index(Request $request)
    {


        $search=$request->search;



        $trainingSchedules =

            $this->service

            ->getAll($search);



        return view(

            'training.training-schedules.index',

            compact(

                'trainingSchedules',

                'search'

            )

        );


    }





    /**
     * Create
     */
    public function create()
    {


        $data =

        $this->service

        ->dropdownData();



        return view(

            'training.training-schedules.create',

            $data

        );


    }







    /**
     * Store
     */
    public function store(Request $request)
    {


        $validated=$request->validate([


            'training_master_id'=>

            'required|exists:training_masters,training_master_id',



            'schedule_title'=>

            'required|max:200',



            'training_date'=>

            'required|date',



            'start_time'=>

            'nullable',



            'end_time'=>

            'nullable',



            'training_mode'=>

            'required',



            'trainer_id'=>

            'nullable|exists:users,id',



            'max_participants'=>

            'nullable|integer'


        ]);





        DB::beginTransaction();


        try{


            $schedule =

            $this->service

            ->create($validated);





            $this->activityLog->create(


                'TRAINING_SCHEDULE',


                'CREATE',


                'Training Schedule Created',


                'TrainingSchedule',


                $schedule->training_schedule_id,


                null,


                $schedule->toArray()


            );





            DB::commit();




            return redirect()

            ->route(
                'training-schedules.index'
            )

            ->with(
                'success',
                'Training Schedule created successfully.'
            );



        }
        catch(\Exception $e)
        {


            DB::rollBack();



            return back()

            ->withInput()

            ->with(
                'error',
                $e->getMessage()
            );


        }



    }








    /**
     * Edit
     */
    public function edit($id)
    {


        $trainingSchedule =

        $this->service

        ->getById($id);



        $data =

        $this->service

        ->dropdownData();




        return view(

            'training.training-schedules.edit',

            array_merge(

                $data,

                compact(
                    'trainingSchedule'
                )

            )

        );


    }








    /**
     * Update
     */
    public function update(

        Request $request,

        $id

    )
    {


        $schedule =

        $this->service

        ->getById($id);



        $validated=$request->validate([


            'training_master_id'=>

            'required',



            'schedule_title'=>

            'required|max:200',



            'training_date'=>

            'required|date',



            'training_mode'=>

            'required'


        ]);





        DB::beginTransaction();


        try{


            $oldData =
            $schedule->toArray();




            $schedule =

            $this->service

            ->update(

                $id,

                $validated

            );




            $this->activityLog->create(


                'TRAINING_SCHEDULE',


                'UPDATE',


                'Training Schedule Updated',


                'TrainingSchedule',


                $id,


                $oldData,


                $schedule->toArray()


            );





            DB::commit();




            return redirect()

            ->route(
                'training-schedules.index'
            )

            ->with(
                'success',
                'Training Schedule updated successfully.'
            );



        }
        catch(\Exception $e)
        {


            DB::rollBack();



            return back()

            ->withInput()

            ->with(
                'error',
                $e->getMessage()
            );


        }


    }








    /**
     * Delete
     */
    public function destroy($id)
    {


        $schedule =

        $this->service

        ->getById($id);




        $this->service

        ->delete($id);




        $this->activityLog->create(


            'TRAINING_SCHEDULE',


            'DELETE',


            'Training Schedule Deleted',


            'TrainingSchedule',


            $id,


            $schedule->toArray(),


            null


        );




        return back()

        ->with(
            'success',
            'Training Schedule deleted successfully.'
        );


    }








    /**
     * Change Status
     */
    public function status(

        Request $request,

        $id

    )
    {


        $request->validate([

            'status'=>

            'required'

        ]);




        $schedule =

        $this->service

        ->getById($id);




        $oldData =
        $schedule->toArray();





        $schedule =

        $this->service

        ->changeStatus(

            $id,

            $request->status

        );





        $this->activityLog->create(


            'TRAINING_SCHEDULE',


            'STATUS_CHANGE',


            'Training Schedule Status Changed',


            'TrainingSchedule',


            $id,


            $oldData,


            $schedule->toArray()


        );




        return back()

        ->with(
            'success',
            'Status updated successfully.'
        );


    }



}