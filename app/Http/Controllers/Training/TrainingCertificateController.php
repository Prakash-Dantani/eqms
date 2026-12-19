<?php

namespace App\Http\Controllers\Training;


use App\Http\Controllers\Controller;

use App\Services\Training\TrainingCertificateService;

use Illuminate\Http\Request;



class TrainingCertificateController extends Controller
{


    protected $service;



    public function __construct(
        TrainingCertificateService $service
    )
    {

        $this->service=$service;

    }







    /**
     * Certificate List
     */
    public function index(Request $request)
    {


        $certificates=$this->service->getAll(

            $request->search

        );



        return view(

            'training.certificates.index',

            compact('certificates')

        );


    }








    /**
     * Certificate Detail
     */
    public function show($id)
    {


        $certificate=$this->service->getById($id);



        return view(

            'training.certificates.show',

            compact('certificate')

        );


    }








    /**
     * Generate Certificate
     */
    public function generate($allocationId)
    {


        try {


            $this->service->generate(

                $allocationId

            );



            return back()

            ->with(

                'success',

                'Certificate generated successfully.'

            );


        }
        catch(\Exception $e)
        {


            return back()

            ->with(

                'error',

                $e->getMessage()

            );


        }


    }








    /**
     * Revoke Certificate
     */
    public function revoke(
        Request $request,
        $id
    )
    {


        $request->validate([

            'reason'=>'required'

        ]);




        $this->service->revoke(

            $id,

            $request->reason

        );




        return back()

        ->with(

            'success',

            'Certificate revoked successfully.'

        );


    }





}