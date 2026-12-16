<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Services\Training\TrainingMasterService;
use App\Services\Training\TrainingActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class TrainingMasterController extends Controller
{


    protected TrainingMasterService $trainingMasterService;

    protected TrainingActivityLogService $activityLog;



    public function __construct(

        TrainingMasterService $trainingMasterService,

        TrainingActivityLogService $activityLog

    )
    {

        $this->trainingMasterService = $trainingMasterService;

        $this->activityLog = $activityLog;

    }





    /**
     * Listing
     */
    public function index(Request $request)
    {

        $search = $request->search;


        $trainingMasters = 
            $this->trainingMasterService
            ->getAll($search);



        return view(

            'training.training-masters.index',

            compact(
                'trainingMasters',
                'search'
            )

        );

    }





    /**
     * Create Page
     */
    public function create()
    {


        $data =
            $this->trainingMasterService
            ->dropdownData();



        return view(

            'training.training-masters.create',

            $data

        );

    }





    /**
     * Store
     */
    public function store(Request $request)
    {


        $validated = $request->validate([


            'training_code'
                =>
            'required|max:50|unique:training_masters,training_code',



            'training_name'
                =>
            'required|max:200',



            'training_type_id'
                =>
            'required|exists:training_types,training_type_id',



            'department_id'
                =>
            'nullable|exists:departments,department_id',



            'trainer_id'
                =>
            'nullable|exists:users,id',



            'duration_minutes'
                =>
            'nullable|integer',



            'pass_percentage'
                =>
            'nullable|numeric|min:0|max:100',



            'validity_days'
                =>
            'nullable|integer',



            'retraining_period_days'
                =>
            'nullable|integer'


        ]);



        DB::beginTransaction();


        try{


            $trainingMaster =

            $this->trainingMasterService
            ->create($validated);




            $this->activityLog->create(


                'TRAINING_MASTER',


                'CREATE',


                'Training Master Created',


                'TrainingMaster',


                $trainingMaster->training_master_id,


                null,


                $trainingMaster->toArray()


            );



            DB::commit();



            return redirect()

            ->route(
                'training-masters.index'
            )

            ->with(
                'success',
                'Training Master created successfully.'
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


        $trainingMaster =

            $this->trainingMasterService
            ->getById($id);



        $data =

            $this->trainingMasterService
            ->dropdownData();



        return view(

            'training.training-masters.edit',

            array_merge(

                $data,

                compact(
                    'trainingMaster'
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


        $trainingMaster =

            $this->trainingMasterService
            ->getById($id);



        $validated=$request->validate([


            'training_code'
            =>
            'required|max:50|unique:training_masters,training_code,'.$id.',training_master_id',



            'training_name'
            =>
            'required|max:200',



            'training_type_id'
            =>
            'required',



            'pass_percentage'
            =>
            'nullable|numeric|min:0|max:100'


        ]);



        DB::beginTransaction();


        try{


            $oldData =
                $trainingMaster->toArray();



            $trainingMaster =

            $this->trainingMasterService
            ->update(
                $id,
                $validated
            );




            $this->activityLog->create(


                'TRAINING_MASTER',


                'UPDATE',


                'Training Master Updated',


                'TrainingMaster',


                $id,


                $oldData,


                $trainingMaster->toArray()


            );




            DB::commit();



            return redirect()

            ->route(
                'training-masters.index'
            )

            ->with(
                'success',
                'Training Master updated successfully.'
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


        $trainingMaster =

        $this->trainingMasterService
        ->getById($id);



        $this->trainingMasterService
        ->delete($id);



        $this->activityLog->create(


            'TRAINING_MASTER',

            'DELETE',

            'Training Master Deleted',

            'TrainingMaster',

            $id,

            $trainingMaster->toArray(),

            null


        );



        return back()

        ->with(
            'success',
            'Training Master deleted successfully.'
        );


    }







    /**
     * Status
     */
    public function status($id)
    {


        $trainingMaster =

        $this->trainingMasterService
        ->getById($id);



        $oldData =
            $trainingMaster->toArray();



        $trainingMaster =

        $this->trainingMasterService
        ->changeStatus($id);




        $this->activityLog->create(


            'TRAINING_MASTER',

            'STATUS_CHANGE',

            'Training Master Status Changed',

            'TrainingMaster',

            $id,

            $oldData,

            $trainingMaster->toArray()


        );



        return back()

        ->with(
            'success',
            'Status updated successfully.'
        );


    }


}