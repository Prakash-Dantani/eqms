<?php

namespace App\Http\Controllers\Training;


use App\Http\Controllers\Controller;

use App\Services\Training\TrainingExamService;

use Illuminate\Http\Request;



class TrainingExamController extends Controller
{

    protected $service;



    public function __construct(
        TrainingExamService $service
    )
    {

        $this->service=$service;

    }







    /**
     * Exam List
     */
    public function index(Request $request)
    {

        $exams=$this->service->getAll(
            $request->search
        );


        return view(
            'training.exams.index',
            compact('exams')
        );

    }








    /**
     * Create Page
     */
    public function create()
    {

        $schedules=$this->service->getSchedules();

        $questionnaires=$this->service->getQuestionnaires();


        return view(
            'training.exams.create',
            compact(
                'schedules',
                'questionnaires'
            )
        );

    }








    /**
     * Store Exam
     */
    public function store(Request $request)
    {


        $data=$request->validate([


            'training_schedule_id'=>'required',

            'questionnaire_id'=>'required',

            'exam_code'=>'required',

            'exam_name'=>'required'


        ]);



        $this->service->create(
            $request->all()
        );



        return redirect()

        ->route('training-exams.index')

        ->with(
            'success',
            'Exam created successfully.'
        );


    }








    /**
     * Show Exam
     */
    public function show($id)
    {

        $exam=$this->service->getById($id);



        return view(
            'training.exams.show',
            compact('exam')
        );

    }








    /**
     * Publish Exam
     */
    public function publish($id)
    {

        $this->service->publish($id);



        return back()

        ->with(
            'success',
            'Exam published successfully.'
        );

    }








    /**
     * Close Exam
     */
    public function close($id)
    {

        $this->service->close($id);



        return back()

        ->with(
            'success',
            'Exam closed successfully.'
        );

    }



}