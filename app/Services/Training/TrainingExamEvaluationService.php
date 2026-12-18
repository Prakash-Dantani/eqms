<?php

namespace App\Services\Training;


use App\Models\Training\TrainingExamAttempt;
use App\Models\Training\TrainingExamAnswer;
use App\Models\Training\TrainingExamQuestion;


use Illuminate\Support\Facades\DB;



class TrainingExamEvaluationService
{


    /**
     * Evaluate Exam
     */
    public function evaluate($attemptId)
    {


        DB::beginTransaction();


        try {


            $attempt = TrainingExamAttempt::with(
                'answers'
            )
            ->findOrFail($attemptId);



            $totalMarks = 0;

            $obtainedMarks = 0;



            foreach(
                $attempt->answers as $answer
            )
            {


                $question = TrainingExamQuestion::find(

                    $answer->exam_question_id

                );



                $totalMarks += $question->marks;



                if($this->checkAnswer($answer))
                {

                    $answer->update([

                        'is_correct'=>1,

                        'marks_obtained'=>$question->marks

                    ]);


                    $obtainedMarks += $question->marks;


                }

            }






            $percentage = 0;


            if($totalMarks > 0)
            {

                $percentage =
                ($obtainedMarks/$totalMarks)*100;

            }





            $result =

            $percentage >=

            $attempt->exam->pass_percentage

            ?

            'Passed'

            :

            'Failed';






            $attempt->update([

                'total_marks'=>$totalMarks,

                'obtained_marks'=>$obtainedMarks,

                'percentage'=>$percentage,

                'result'=>$result,

                'status'=>'Completed',

                'end_time'=>now()

            ]);



            DB::commit();



            return $attempt;



        }
        catch(\Exception $e)
        {

            DB::rollBack();

            throw $e;

        }


    }








    /**
     * Check Answer
     */
    private function checkAnswer($answer)
    {


        /*
            Currently supports:

            MCQ
            TRUE/FALSE
            YES/NO

            Future:
            Descriptive evaluation
        */


        return

        strtolower(trim($answer->answer))

        ==

        strtolower(trim(

            $answer->question->correct_answer ?? ''

        ));


    }



}