<x-app-layout>


    <div class="page-header">


        <div>

            <h1 class="page-title">

                {{ $exam->exam_name }}

            </h1>


            <p class="page-subtitle">

                Training / Examination / Attempt

            </p>


        </div>


    </div>




    <div class="container-fluid">


        <div class="card">


            <div class="card-body">



                <form method="POST" action="{{ route('training-exams.submit',$attempt->attempt_id) }}">


                    @csrf




                    @foreach($exam->questions as $question)



                    <div class="card mb-3">


                        <div class="card-header">


                            <strong>

                                Question {{ $loop->iteration }}

                            </strong>


                            <span class="float-end">

                                Marks : {{ $question->marks }}

                            </span>


                        </div>




                        <div class="card-body">



                            <p>

                                {{ $question->question_text }}

                            </p>




                            @if($question->question_type == 'MCQ')


                            <input type="text" name="answers[{{ $question->exam_question_id }}]" class="form-control"
                                placeholder="Enter Answer">



                            @elseif($question->question_type == 'TRUE_FALSE')


                            <select name="answers[{{ $question->exam_question_id }}]" class="form-control">


                                <option value="">

                                    Select

                                </option>


                                <option value="True">

                                    True

                                </option>


                                <option value="False">

                                    False

                                </option>


                            </select>



                            @else



                            <textarea name="answers[{{ $question->exam_question_id }}]" class="form-control"></textarea>



                            @endif



                        </div>


                    </div>



                    @endforeach





                    <button class="btn btn-primary">

                        Submit Exam

                    </button>



                </form>


            </div>


        </div>


    </div>


</x-app-layout>