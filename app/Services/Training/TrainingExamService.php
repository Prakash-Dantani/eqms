<?php

namespace App\Services\Training;

use App\Models\Training\TrainingExam;
use App\Models\Training\TrainingExamQuestion;
use App\Models\Training\TrainingQuestionnaire;
use App\Models\Training\TrainingSchedule;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class TrainingExamService
{

    /**
     * Exam Listing
     */
    public function getAll($search = null)
    {

        return TrainingExam::with([
            'schedule',
            'questionnaire'
        ])
        ->when($search,function($query) use($search){

            $query->where(
                'exam_name',
                'LIKE',
                "%{$search}%"
            );

        })
        ->orderBy(
            'exam_id',
            'DESC'
        )
        ->paginate(15)
        ->withQueryString();

    }





    /**
     * Create Exam From Schedule
     */
    public function create(array $data)
    {

        DB::beginTransaction();

        try {


            $exam = TrainingExam::create([

                'training_schedule_id'=>$data['training_schedule_id'],

                'questionnaire_id'=>$data['questionnaire_id'],

                'exam_code'=>$data['exam_code'],

                'exam_name'=>$data['exam_name'],

                'exam_type'=>$data['exam_type'] ?? 'Post Assessment',

                'duration_minutes'=>$data['duration_minutes'] ?? 30,

                'pass_percentage'=>$data['pass_percentage'] ?? 70,

                'max_attempts'=>$data['max_attempts'] ?? 3,

                'allow_retest'=>$data['allow_retest'] ?? 1,

                'random_question_order'=>$data['random_question_order'] ?? 0,

                'random_option_order'=>$data['random_option_order'] ?? 0,

                'status'=>'Draft',

                'created_by'=>Auth::id()

            ]);



            $this->createQuestionSnapshot(

                $exam->exam_id,

                $data['questionnaire_id']

            );



            DB::commit();


            return $exam;


        } catch(\Exception $e) {


            DB::rollBack();

            throw $e;

        }


    }







    /**
     * Create Exam Question Snapshot
     */
    private function createQuestionSnapshot(
        $examId,
        $questionnaireId
    )
    {


        $questionnaire = TrainingQuestionnaire::with(
            'questions.question'
        )
        ->findOrFail($questionnaireId);



        foreach(
            $questionnaire->questions as $question
        )
        {


            TrainingExamQuestion::create([

                'exam_id'=>$examId,

                'question_id'=>$question->question_id,

                'question_text'=>$question->question->question_text,

                'question_type'=>$question->question->question_type,

                'marks'=>$question->marks,

                'sequence_no'=>$question->sequence_no

            ]);


        }


    }








    /**
     * Publish Exam
     */
    public function publish($id)
    {


        $exam = $this->getById($id);



        $exam->update([

            'status'=>'Published',

            'published_by'=>Auth::id(),

            'published_at'=>now()

        ]);



        return $exam;

    }







    /**
     * Close Exam
     */
    public function close($id)
    {

        $exam=$this->getById($id);


        $exam->update([

            'status'=>'Closed',

            'updated_by'=>Auth::id()

        ]);


        return $exam;

    }







    /**
     * Exam Detail
     */
    public function getById($id)
    {

        return TrainingExam::with([

            'schedule',

            'questionnaire',

            'questions'

        ])
        ->findOrFail($id);

    }







    /**
     * Schedule Dropdown
     */
    public function getSchedules()
    {

        return TrainingSchedule::where(

            'status',
            '!=',
            'Cancelled'

        )
        ->orderBy(
            'training_schedule_id',
            'DESC'
        )
        ->get();

    }







    /**
     * Questionnaire Dropdown
     */
    public function getQuestionnaires()
    {

        return TrainingQuestionnaire::where(

            'status',

            'Effective'

        )
        ->orderBy(
            'questionnaire_id',
            'DESC'
        )
        ->get();

    }



}