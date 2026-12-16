<?php

namespace App\Http\Controllers\Training;


use App\Http\Controllers\Controller;

use App\Services\Training\TrainingAllocationService;
use App\Services\Training\TrainingActivityLogService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;



class TrainingAllocationController extends Controller
{


    protected TrainingAllocationService $service;


    protected TrainingActivityLogService $activityLog;



    public function __construct(

        TrainingAllocationService $service,

        TrainingActivityLogService $activityLog

    )
    {

        $this->service = $service;

        $this->activityLog = $activityLog;

    }






    /**
     * Allocation Listing
     */
    public function index(Request $request)
    {


        $search = $request->search;



        $allocations =

            $this->service

            ->getAll($search);



        return view(

            'training.training-allocations.index',

            compact(

                'allocations',

                'search'

            )

        );


    }







    /**
     * Create Allocation Page
     */
    public function create()
    {


        $schedules =

        $this->service

        ->getSchedules();



        $employees =

        $this->service

        ->getEmployees();




        return view(

            'training.training-allocations.create',

            compact(

                'schedules',

                'employees'

            )

        );


    }








    /**
     * Store Multiple Employee Allocation
     */
    public function store(Request $request)
    {


        $validated=$request->validate([



            'training_schedule_id'

            =>

            'required|exists:training_schedules,training_schedule_id',




            'employees'

            =>

            'required|array|min:1',




            'employees.*'

            =>

            'exists:users,id'


        ]);





        DB::beginTransaction();


        try{


            $allocations =

            $this->service

            ->allocate(


                $validated['training_schedule_id'],


                $validated['employees']


            );





            foreach($allocations as $allocation)
            {


                $this->activityLog->create(



                    'TRAINING_ALLOCATION',



                    'CREATE',



                    'Employee allocated for training',



                    'TrainingAllocation',



                    $allocation->training_allocation_id,



                    null,



                    $allocation->toArray()



                );


            }






            DB::commit();





            return redirect()

            ->route(

                'training-allocations.index'

            )

            ->with(

                'success',

                'Employees allocated successfully.'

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
     * View Allocation Detail
     */
    public function show($id)
    {


        $allocation =

        $this->service

        ->getById($id);



        return view(

            'training.training-allocations.show',

            compact(

                'allocation'

            )

        );


    }








    /**
     * Update Status
     */
    public function updateStatus(

        Request $request,

        $id

    )
    {


        $request->validate([


            'status'=>

            'required'

        ]);




        $allocation =

        $this->service

        ->getById($id);




        $oldData =

        $allocation->toArray();





        $allocation =

        $this->service

        ->changeStatus(

            $id,

            $request->status

        );





        $this->activityLog->create(


            'TRAINING_ALLOCATION',


            'STATUS_CHANGE',


            'Training allocation status changed',


            'TrainingAllocation',


            $id,


            $oldData,


            $allocation->toArray()


        );





        return back()

        ->with(

            'success',

            'Status updated successfully.'

        );


    }








    /**
     * Attendance Update
     */
    public function attendance(

        Request $request,

        $id

    )
    {


        $request->validate([


            'attendance_status'=>

            'required|in:Pending,Present,Absent'


        ]);




        $allocation =

        $this->service

        ->getById($id);




        $oldData =

        $allocation->toArray();





        $allocation =

        $this->service

        ->updateAttendance(

            $id,

            $request->attendance_status

        );






        $this->activityLog->create(


            'TRAINING_ALLOCATION',


            'ATTENDANCE_UPDATE',


            'Employee attendance updated',


            'TrainingAllocation',


            $id,


            $oldData,


            $allocation->toArray()


        );





        return back()

        ->with(

            'success',

            'Attendance updated.'

        );


    }









    /**
     * Delete Allocation
     */
    public function destroy($id)
    {


        $allocation =

        $this->service

        ->getById($id);




        $this->service

        ->delete($id);





        $this->activityLog->create(


            'TRAINING_ALLOCATION',


            'DELETE',


            'Training allocation deleted',


            'TrainingAllocation',


            $id,


            $allocation->toArray(),


            null


        );





        return back()

        ->with(

            'success',

            'Allocation deleted.'

        );


    }



}