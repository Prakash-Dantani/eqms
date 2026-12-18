<?php

namespace App\Services\Training;


use App\Models\Training\TrainingMaster;
use App\Models\Training\TrainingQuestionnaire;
use App\Models\Training\TrainingQuestionnaireQuestion;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;



class TrainingQuestionnaireService
{


    /**
     * Questionnaire Listing
     */
    public function getAll($search=null)
    {


        return TrainingQuestionnaire::with(

            'trainingMaster'

        )


        ->when(

            $search,

            function($query) use($search){


                $query->where(

                    'questionnaire_name',

                    'LIKE',

                    "%{$search}%"

                );


            }

        )


        ->orderBy(

            'questionnaire_id',

            'DESC'

        )


        ->paginate(15)

        ->withQueryString();



    }







    /**
     * Create Questionnaire
     */
    public function create(array $data)
    {


        return TrainingQuestionnaire::create([



            'training_master_id'=>

            $data['training_master_id'],



            'questionnaire_code'=>

            $data['questionnaire_code'],



            'questionnaire_name'=>

            $data['questionnaire_name'],



            'version_no'=>

            1,



            'pass_percentage'=>

            $data['pass_percentage'] ?? 70,



            'status'=>

            'Draft',



            'remarks'=>

            $data['remarks'] ?? null,



            'created_by'=>

            Auth::id()



        ]);



    }









    /**
     * Create New Version
     */
    public function createNewVersion($questionnaireId)
    {


        $old =

        $this->getById($questionnaireId);





        return TrainingQuestionnaire::create([



            'training_master_id'=>

            $old->training_master_id,



            'questionnaire_code'=>

            $old->questionnaire_code,



            'questionnaire_name'=>

            $old->questionnaire_name,



            'version_no'=>

            $old->version_no + 1,



            'pass_percentage'=>

            $old->pass_percentage,



            'status'=>

            'Draft',



            'created_by'=>

            Auth::id()



        ]);



    }









    /**
     * Attach Questions
     */
    public function attachQuestions(

        $questionnaireId,

        array $questions

    )
    {


        DB::beginTransaction();


        try{


            foreach(

                $questions as $index=>$question

            )

            {


                TrainingQuestionnaireQuestion::updateOrCreate([


                    'questionnaire_id'=>

                    $questionnaireId,



                    'question_id'=>

                    $question['question_id']



                ],[


                    'sequence_no'=>

                    $index+1,



                    'marks'=>

                    $question['marks'] ?? 1,



                    'is_mandatory'=>

                    $question['is_mandatory'] ?? 1,



                    'created_by'=>

                    Auth::id()



                ]);



            }




            DB::commit();



            return true;



        }

        catch(\Exception $e)

        {


            DB::rollBack();


            throw $e;


        }



    }








    /**
     * Publish Questionnaire
     */
    public function approve($id)
    {


        $questionnaire =

        $this->getById($id);



        $questionnaire->update([



            'status'=>

            'Approved',



            'approved_by'=>

            Auth::id(),



            'approved_at'=>

            now()



        ]);




        return $questionnaire;



    }









    /**
     * Make Effective
     */
    public function makeEffective($id)
    {


        $questionnaire =

        $this->getById($id);



        $questionnaire->update([


            'status'=>

            'Effective',



            'effective_from'=>

            now()->format('Y-m-d')



        ]);



        return $questionnaire;


    }









    /**
     * Retire Version
     */
    public function retire($id)
    {


        $questionnaire =

        $this->getById($id);



        $questionnaire->update([



            'status'=>

            'Obsolete',



            'effective_to'=>

            now()->format('Y-m-d')



        ]);



        return $questionnaire;



    }









    /**
     * Get Questionnaire
     */
    public function getById($id)
    {


        return TrainingQuestionnaire::with([


            'questions.question.options'


        ])

        ->findOrFail($id);



    }









    /**
     * Training Dropdown
     */
    public function getTrainingMasters()
    {


        return TrainingMaster::where(

            'is_active',

            1

        )

        ->orderBy(

            'training_name'

        )

        ->get();



    }







    /**
     * Effective Questionnaire
     */
    public function getEffective($trainingMasterId)
    {


        return TrainingQuestionnaire::where(

            'training_master_id',

            $trainingMasterId

        )

        ->where(

            'status',

            'Effective'

        )

        ->latest(

            'version_no'

        )

        ->first();



    }



}