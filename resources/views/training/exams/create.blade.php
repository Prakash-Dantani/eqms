<x-app-layout>


    <div class="page-header">


        <div>

            <h1 class="page-title">
                Create Training Exam
            </h1>


            <p class="page-subtitle">
                Training / Training Exams / Create
            </p>


        </div>


    </div>




    <div class="container-fluid">


        <div class="card">


            <div class="card-body">


                <form method="POST" action="{{ route('training-exams.store') }}">


                    @csrf



                    <div class="row">


                        <div class="col-md-4">


                            <label>

                                Training Schedule

                            </label>


                            <select name="training_schedule_id" class="form-control" required>


                                <option value="">

                                    Select Schedule

                                </option>


                                @foreach($schedules as $schedule)


                                <option value="{{ $schedule->training_schedule_id }}">


                                    {{ $schedule->training_name ?? 'Schedule '.$schedule->training_schedule_id }}


                                </option>


                                @endforeach


                            </select>


                        </div>




                        <div class="col-md-4">


                            <label>

                                Questionnaire

                            </label>


                            <select name="questionnaire_id" class="form-control" required>


                                <option value="">

                                    Select Questionnaire

                                </option>


                                @foreach($questionnaires as $questionnaire)


                                <option value="{{ $questionnaire->questionnaire_id }}">


                                    {{ $questionnaire->questionnaire_name }}
                                    (V{{ $questionnaire->version_no }})


                                </option>


                                @endforeach


                            </select>


                        </div>





                        <div class="col-md-4">


                            <label>

                                Exam Code

                            </label>


                            <input type="text" name="exam_code" class="form-control" required>


                        </div>



                    </div>



                    <br>



                    <div class="row">


                        <div class="col-md-6">


                            <label>

                                Exam Name

                            </label>


                            <input type="text" name="exam_name" class="form-control" required>


                        </div>



                        <div class="col-md-3">


                            <label>

                                Duration Minutes

                            </label>


                            <input type="number" name="duration_minutes" class="form-control" value="30">


                        </div>



                        <div class="col-md-3">


                            <label>

                                Pass Percentage

                            </label>


                            <input type="number" name="pass_percentage" class="form-control" value="70">


                        </div>



                    </div>



                    <br>


                    <button class="btn btn-primary">

                        Save Exam

                    </button>



                </form>


            </div>


        </div>


    </div>


</x-app-layout>