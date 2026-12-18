<?php

namespace App\Http\Controllers\Training;


use App\Http\Controllers\Controller;


use App\Models\Training\TrainingExam;

use App\Models\Training\TrainingExamAttempt;

use App\Models\Training\TrainingExamAnswer;


use App\Services\Training\TrainingExamEvaluationService;


use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;



class TrainingExamAttemptController extends Controller
{


    protected $evaluationService;



    public function __construct(
        TrainingExamEvaluationService $evaluationService
    )
    {

        $this->evaluationService=$evaluationService;

    }








    /**
     * Start Exam
     */
    public function start($examId)
    {


        $exam=TrainingExam::with(
            'questions'
        )
        ->findOrFail($examId);



        $attempt=TrainingExamAttempt::create([


            'exam_id'=>$examId,

            'training_allocation_id'=>request('training_allocation_id'),

            'attempt_no'=>1,

            'start_time'=>now(),

            'status'=>'Started',

            'created_by'=>Auth::id()


        ]);




        return view(

            'training.exams.attempt',

            compact(
                'exam',
                'attempt'
            )

        );

    }









    /**
     * Submit Exam
     */
    public function submit(

        Request $request,

        $attemptId

    )
    {


        foreach(

            $request->answers ?? []

            as $questionId=>$answer

        )
        {


            TrainingExamAnswer::create([


                'attempt_id'=>$attemptId,


                'exam_question_id'=>$questionId,


                'answer'=>$answer


            ]);

        }






        $this->evaluationService->evaluate(

            $attemptId

        );





        return redirect()

        ->route(
            'training-exam-result',
            $attemptId
        )

        ->with(

            'success',

            'Exam submitted successfully.'

        );


    }









    /**
     * Result
     */
    public function result($attemptId)
    {


        $attempt=

        TrainingExamAttempt::with([

            'exam',

            'answers'

        ])

        ->findOrFail($attemptId);



        return view(

            'training.exams.result',

            compact('attempt')

        );

    }



}