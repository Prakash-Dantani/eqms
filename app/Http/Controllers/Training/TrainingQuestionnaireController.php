<?php

namespace App\Http\Controllers\Training;


use App\Http\Controllers\Controller;


use App\Services\Training\TrainingQuestionnaireService;
use App\Services\Training\TrainingQuestionService;


use Illuminate\Http\Request;



class TrainingQuestionnaireController extends Controller
{


    protected $service;

    protected $questionService;



    public function __construct(

        TrainingQuestionnaireService $service,

        TrainingQuestionService $questionService

    )
    {

        $this->service=$service;

        $this->questionService=$questionService;

    }






    /**
     * List
     */
    public function index(Request $request)
    {


        $questionnaires=

        $this->service->getAll(

            $request->search

        );



        return view(

            'training.questionnaires.index',

            compact('questionnaires')

        );


    }







    /**
     * Create
     */
    public function create()
    {


        $trainings=

        $this->service

        ->getTrainingMasters();



        return view(

            'training.questionnaires.create',

            compact('trainings')

        );


    }








    /**
     * Store
     */
    public function store(Request $request)
    {


        $data=$request->validate([


            'training_master_id'=>

            'required',



            'questionnaire_name'=>

            'required',



            'questionnaire_code'=>

            'required',


        ]);



        $this->service->create($request->all());



        return redirect()

        ->route('training-questionnaires.index')

        ->with(

            'success',

            'Questionnaire created.'

        );


    }








    /**
     * View
     */
    public function show($id)
    {


        $questionnaire=

        $this->service->getById($id);



        $questions=

        $this->questionService

        ->getActiveQuestions();



        return view(

            'training.questionnaires.show',

            compact(

                'questionnaire',

                'questions'

            )

        );


    }









    /**
     * Attach Questions
     */
    public function attachQuestions(Request $request, $id)
    {
        $request->validate([
            'questions'=>
            'required|array'
        ]);
        
        $questions = $request->questions;

        $questions = array_filter($questions, function ($question) {
            return is_array($question) && array_key_exists('question_id', $question);
        });

        // Re-index keys if needed
        $questions = array_values($questions);

        $this->service->attachQuestions($id, $questions);

        return back()->with('success', 'Questions attached.');

    }










    /**
     * Create New Version
     */
    public function newVersion($id)
    {


        $this->service

        ->createNewVersion($id);



        return back()

        ->with(

            'success',

            'New version created.'

        );


    }









    /**
     * Approve
     */
    public function approve($id)
    {


        $this->service

        ->approve($id);



        return back()

        ->with(

            'success',

            'Questionnaire approved.'

        );


    }








    /**
     * Make Effective
     */
    public function effective($id)
    {


        $this->service

        ->makeEffective($id);



        return back()

        ->with(

            'success',

            'Questionnaire effective.'

        );


    }









    /**
     * Retire
     */
    public function retire($id)
    {


        $this->service

        ->retire($id);



        return back()

        ->with(

            'success',

            'Questionnaire retired.'

        );


    }


}