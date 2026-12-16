<?php

namespace App\Http\Controllers\Training;


use App\Http\Controllers\Controller;
use App\Services\Training\TrainingActivityLogService;


class TrainingActivityLogController extends Controller
{


    protected TrainingActivityLogService $service;



    public function __construct(
        TrainingActivityLogService $service
    )
    {

        $this->service=$service;

    }



    public function index()
    {


        $logs=$this->service
            ->getAll();



        return view(
            'training.activity-logs.index',
            compact('logs')
        );


    }


}