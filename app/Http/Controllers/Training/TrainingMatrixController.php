<?php

namespace App\Http\Controllers\Training;


use App\Http\Controllers\Controller;

use App\Services\Training\TrainingMatrixService;

use Illuminate\Http\Request;



class TrainingMatrixController extends Controller
{


    protected $service;



    public function __construct(
        TrainingMatrixService $service
    )
    {

        $this->service=$service;

    }







    /**
     * Training Matrix Dashboard
     */
    public function index()
    {


        return view(

            'training.matrix.index'

        );


    }









    /**
     * Employee Matrix
     */
    public function employeeMatrix(
        Request $request
    )
    {


        $matrix=$this->service->employeeMatrix(

            $request->employee_id

        );



        return view(

            'training.matrix.employee',

            compact('matrix')

        );


    }









    /**
     * Department Compliance
     */
    public function departmentCompliance(
        Request $request
    )
    {


        $data=$this->service->departmentCompliance(

            $request->department_id

        );



        return view(

            'training.matrix.department',

            compact('data')

        );


    }









    /**
     * Pending Training
     */
    public function pending()
    {


        $trainings=$this->service->pendingTrainings();



        return view(

            'training.matrix.pending',

            compact('trainings')

        );


    }









    /**
     * Expired Training
     */
    public function expired()
    {


        $certificates=$this->service->expiredTrainings();



        return view(

            'training.matrix.expired',

            compact('certificates')

        );


    }



}