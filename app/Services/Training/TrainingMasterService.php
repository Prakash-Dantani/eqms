<?php

namespace App\Services\Training;

use App\Models\Training\TrainingMaster;
use Illuminate\Support\Facades\Auth;
use App\Models\Training\TrainingType;
use App\Models\Department;
use App\Models\User;

class TrainingMasterService
{


    /**
     * Get Training Master Listing
     */
    public function getAll($search = null)
    {

        return TrainingMaster::with([

            'trainingType',

            'department',

            'trainer'

        ])

        ->when(
            $search,
            function($query) use ($search){

                $query->where(function($q) use($search){


                    $q->where(
                        'training_name',
                        'LIKE',
                        "%{$search}%"
                    )


                    ->orWhere(
                        'training_code',
                        'LIKE',
                        "%{$search}%"
                    );


                });


            }
        )


        ->orderBy(
            'training_master_id',
            'DESC'
        )


        ->paginate(10)

        ->withQueryString();

    }





    /**
     * Create Training Master
     */
    public function create(array $data)
    {

        $data['created_by'] = Auth::id();


        return TrainingMaster::create($data);

    }





    /**
     * Find Training Master
     */
    public function getById($id)
    {

        return TrainingMaster::with([

            'trainingType',

            'department',

            'trainer'

        ])

        ->findOrFail($id);

    }





    /**
     * Update Training Master
     */
    public function update($id,array $data)
    {


        $trainingMaster =
            $this->getById($id);



        $data['updated_by'] = Auth::id();



        $trainingMaster->update($data);



        return $trainingMaster;

    }





    /**
     * Delete Training Master
     */
    public function delete($id)
    {

        $trainingMaster =
            $this->getById($id);



        return $trainingMaster->delete();

    }





    /**
     * Change Status
     */
    public function changeStatus($id)
    {

        $trainingMaster =
            $this->getById($id);



        $trainingMaster->update([


            'is_active' => 
                !$trainingMaster->is_active,


            'updated_by'=>Auth::id()


        ]);



        return $trainingMaster;

    }





    /**
     * Dropdown Data
     */
    public function dropdownData()
    {

        return [

            'trainingTypes'=>
                TrainingType::where(
                    'is_active',
                    1
                )
                ->orderBy(
                    'display_order'
                )
                ->get(),



            'departments'=>
            Department::where(
                    'status',
                    1
                )
                ->orderBy(
                    'department_name'
                )
                ->get(),



            'trainers'=>
                User::where(
                    'status',
                    1
                )
                ->orderBy(
                    'name'
                )
                ->get()

        ];

    }




}