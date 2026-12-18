<?php

namespace App\Http\Controllers\Training;


use App\Http\Controllers\Controller;

use App\Services\Training\TrainingQuestionService;

use Illuminate\Http\Request;


class TrainingQuestionController extends Controller
{


    protected $service;



    public function __construct(
        TrainingQuestionService $service
    )
    {

        $this->service = $service;

    }




    /**
     * Question List
     */
    public function index(Request $request)
    {


        $questions =

        $this->service->getAll(

            $request->search

        );



        return view(

            'training.questions.index',

            compact('questions')

        );


    }







    /**
     * Create Page
     */
    public function create()
    {


        return view(

            'training.questions.create'

        );


    }







    /**
     * Store Question
     */
    public function store(Request $request)
    {


        $data=$request->validate([


            'question_text'=>

            'required',



            'question_type'=>

            'required',



            'marks'=>

            'required|integer',



        ]);



        $data=$request->all();



        $this->service->create($data);



        return redirect()

        ->route('training-questions.index')

        ->with(

            'success',

            'Question created successfully.'

        );


    }








    /**
     * Edit
     */
    public function edit($id)
    {


        $question=

        $this->service->getById($id);



        return view(

            'training.questions.edit',

            compact('question')

        );


    }









    /**
     * Update
     */
    public function update(

        Request $request,

        $id

    )
    {


        $data=$request->all();



        $this->service->update(

            $id,

            $data

        );



        return redirect()

        ->route('training-questions.index')

        ->with(

            'success',

            'Question updated successfully.'

        );


    }









    /**
     * Delete
     */
    public function destroy($id)
    {


        $this->service->delete($id);



        return back()

        ->with(

            'success',

            'Question deleted.'

        );


    }


}