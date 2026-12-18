<?php

namespace App\Services\Training;


use App\Models\Training\TrainingQuestion;
use App\Models\Training\TrainingQuestionOption;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;



class TrainingQuestionService
{


    /**
     * Question List
     */
    public function getAll($search = null)
    {


        return TrainingQuestion::with('options')


        ->when(

            $search,

            function($query) use($search){

                $query->where(

                    'question_text',

                    'LIKE',

                    "%{$search}%"

                );

            }

        )


        ->orderBy(

            'question_id',

            'DESC'

        )


        ->paginate(15)

        ->withQueryString();



    }







    /**
     * Create Question
     */
    public function create(array $data)
    {


        DB::beginTransaction();


        try{


            $question = TrainingQuestion::create([


                'question_text'=>

                $data['question_text'],



                'question_type'=>

                $data['question_type'],



                'image_path'=>

                $data['image_path'] ?? null,



                'correct_answer'=>

                $data['correct_answer'] ?? null,



                'marks'=>

                $data['marks'] ?? 1,



                'is_active'=>

                $data['is_active'] ?? 1,



                'created_by'=>

                Auth::id()


            ]);





            $this->saveOptions(

                $question->question_id,

                $data

            );





            DB::commit();



            return $question;



        }

        catch(\Exception $e)

        {


            DB::rollBack();


            throw $e;


        }



    }









    /**
     * Update Question
     */
    public function update($id,array $data)
    {


        DB::beginTransaction();


        try{


            $question =

            $this->getById($id);





            $question->update([


                'question_text'=>

                $data['question_text'],



                'question_type'=>

                $data['question_type'],



                'image_path'=>

                $data['image_path'] ?? null,



                'correct_answer'=>

                $data['correct_answer'] ?? null,



                'marks'=>

                $data['marks'] ?? 1,



                'is_active'=>

                $data['is_active'] ?? 1,



                'updated_by'=>

                Auth::id()



            ]);






            $question->options()->delete();




            $this->saveOptions(

                $question->question_id,

                $data

            );




            DB::commit();


            return $question->fresh('options');



        }

        catch(\Exception $e)

        {


            DB::rollBack();


            throw $e;


        }



    }








    /**
     * Save Question Options
     */
    private function saveOptions(

        $questionId,

        $data

    )
    {



        if(

            empty($data['options'])

        )

        {

            return;

        }






        foreach(

            $data['options']

            as $key=>$option

        )

        {


            TrainingQuestionOption::create([



                'question_id'=>

                $questionId,



                'option_text'=>

                $option,



                'is_correct'=>

                in_array(

                    $key,

                    $data['correct_options'] ?? []

                ),



                'sort_order'=>

                $key+1



            ]);


        }



    }









    /**
     * Get Question
     */
    public function getById($id)
    {


        return TrainingQuestion::with(

            'options'

        )

        ->findOrFail($id);



    }









    /**
     * Delete Question
     */
    public function delete($id)
    {


        DB::beginTransaction();


        try{


            $question =

            $this->getById($id);



            $question->options()->delete();



            $question->delete();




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
     * Dropdown
     */
    public function getActiveQuestions()
    {


        return TrainingQuestion::where(

            'is_active',

            1

        )

        ->orderBy(

            'question_id',

            'DESC'

        )

        ->get();



    }



}