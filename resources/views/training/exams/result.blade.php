<x-app-layout>


    <div class="page-header">


        <div>

            <h1 class="page-title">

                Exam Result

            </h1>


            <p class="page-subtitle">

                Training / Examination / Result

            </p>


        </div>


    </div>




    <div class="container-fluid">



        <div class="card">



            <div class="card-body">



                <div class="row">



                    <div class="col-md-4">


                        <strong>

                            Exam:

                        </strong>


                        {{ $attempt->exam->exam_name }}



                    </div>





                    <div class="col-md-4">


                        <strong>

                            Score:

                        </strong>


                        {{ $attempt->obtained_marks }}

                        /

                        {{ $attempt->total_marks }}



                    </div>





                    <div class="col-md-4">


                        <strong>

                            Percentage:

                        </strong>


                        {{ $attempt->percentage }}%



                    </div>



                </div>



                <hr>




                <div class="text-center">


                    @if($attempt->result == 'Passed')


                    <span class="badge bg-success" style="font-size:18px">


                        PASSED


                    </span>



                    @elseif($attempt->result == 'Failed')


                    <span class="badge bg-danger" style="font-size:18px">


                        FAILED


                    </span>



                    @else


                    <span class="badge bg-warning" style="font-size:18px">


                        PENDING


                    </span>


                    @endif



                </div>



                <hr>



                <h5>

                    Answer Details

                </h5>




                <table class="table table-bordered">


                    <thead class="table-dark">


                        <tr>


                            <th>

                                Question

                            </th>


                            <th>

                                Answer

                            </th>


                            <th>

                                Result

                            </th>


                            <th>

                                Marks

                            </th>


                        </tr>


                    </thead>



                    <tbody>



                        @foreach($attempt->answers as $answer)


                        <tr>



                            <td>

                                {{ $answer->question->question_text ?? '-' }}

                            </td>



                            <td>

                                {{ $answer->answer }}

                            </td>



                            <td>


                                @if($answer->is_correct)


                                <span class="badge bg-success">

                                    Correct

                                </span>


                                @else


                                <span class="badge bg-danger">

                                    Wrong

                                </span>


                                @endif


                            </td>



                            <td>

                                {{ $answer->marks_obtained }}

                            </td>



                        </tr>



                        @endforeach



                    </tbody>


                </table>



            </div>



        </div>



    </div>


</x-app-layout>