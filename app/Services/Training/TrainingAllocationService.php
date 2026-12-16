<?php

namespace App\Services\Training;


use App\Models\Training\TrainingAllocation;
use App\Models\Training\TrainingSchedule;
use App\Models\User;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;



class TrainingAllocationService
{


    /**
     * Training Allocation Listing
     */
    public function getAll($search = null)
    {


        return TrainingAllocation::with([

            'schedule.trainingMaster',

            'employee'

        ])

        ->when(

            $search,

            function($query) use($search){


                $query->whereHas(

                    'employee',

                    function($q) use($search){


                        $q->where(

                            'name',

                            'LIKE',

                            "%{$search}%"

                        );


                    }

                );


            }

        )


        ->orderBy(

            'training_allocation_id',

            'DESC'

        )


        ->paginate(20)

        ->withQueryString();



    }







    /**
     * Get Schedule Dropdown
     */
    public function getSchedules()
    {


        return TrainingSchedule::with(

            'trainingMaster'

        )


        ->whereIn(

            'status',

            [

                'Scheduled',

                'Upcoming'

            ]

        )


        ->orderBy(

            'training_date',

            'ASC'

        )


        ->get();


    }







    /**
     * Get Employees
     */
    public function getEmployees()
    {


        return User::where(

            'status',

            1

        )

        ->orderBy(

            'name'

        )

        ->get();


    }







    /**
     * Allocate Multiple Employees
     */
    public function allocate(

        $scheduleId,

        array $employees

    )
    {


        DB::beginTransaction();


        try{


            $created=[];



            foreach($employees as $employeeId)

            {



                /**
                 * Duplicate Check
                 */
                $exists = TrainingAllocation::where(

                    'training_schedule_id',

                    $scheduleId

                )

                ->where(

                    'employee_id',

                    $employeeId

                )

                ->exists();





                if(!$exists)

                {


                    $created[] = TrainingAllocation::create([



                        'training_schedule_id'=>

                        $scheduleId,



                        'employee_id'=>

                        $employeeId,



                        'allocation_date'=>

                        now()->format('Y-m-d'),



                        'status'=>

                        'Pending',



                        'attendance_status'=>

                        'Pending',



                        'created_by'=>

                        Auth::id()



                    ]);



                }



            }





            DB::commit();



            return $created;


        }

        catch(\Exception $e)

        {


            DB::rollBack();


            throw $e;


        }



    }







    /**
     * Get Single Allocation
     */
    public function getById($id)
    {


        return TrainingAllocation::with([


            'schedule.trainingMaster',

            'employee'


        ])

        ->findOrFail($id);


    }







    /**
     * Update Allocation
     */
    public function update(

        $id,

        array $data

    )
    {


        $allocation =

        $this->getById($id);



        $data['updated_by']=Auth::id();



        $allocation->update($data);



        return $allocation;


    }








    /**
     * Update Training Status
     */
    public function changeStatus(

        $id,

        $status

    )
    {


        $allocation =

        $this->getById($id);



        $allocation->update([


            'status'=>$status,


            'updated_by'=>Auth::id()


        ]);



        return $allocation;


    }








    /**
     * Update Attendance
     */
    public function updateAttendance(

        $id,

        $attendanceStatus

    )
    {


        $allocation =

        $this->getById($id);



        $allocation->update([


            'attendance_status'=>

            $attendanceStatus,


            'updated_by'=>

            Auth::id()


        ]);



        return $allocation;


    }








    /**
     * Complete Training
     */
    public function complete(

        $id,

        $score = null,

        $result = 'Pending'

    )
    {


        $allocation =

        $this->getById($id);



        $allocation->update([


            'status'=>

            'Completed',



            'completion_date'=>

            now(),



            'score'=>

            $score,



            'result'=>

            $result,



            'updated_by'=>

            Auth::id()


        ]);



        return $allocation;


    }








    /**
     * Delete Allocation
     */
    public function delete($id)
    {


        return $this->getById($id)

        ->delete();


    }



}