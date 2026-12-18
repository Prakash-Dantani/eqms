<x-app-layout>

    <div class="page-header">
        <div>
            <h1 class="page-title">Training Questionnaire</h1>
            <p class="page-subtitle">Training / Create Questionnaire</p>
        </div>

    </div>


    <div class="container-fluid">


        <div class="card">


            <div class="card-header">

                <h4>

                    <i class="fas fa-file-alt"></i>

                    Create Training Questionnaire

                </h4>

            </div>



            <form method="POST" action="{{ route('training-questionnaires.store') }}">


                @csrf


                <div class="card-body">



                    <div class="row">



                        <div class="col-md-4">


                            <label>

                                Training Master *

                            </label>


                            <select name="training_master_id" class="form-control" required>


                                <option value="">

                                    Select Training

                                </option>



                                @foreach($trainings as $training)


                                <option value="{{ $training->training_master_id }}">


                                    {{ $training->training_name }}


                                </option>


                                @endforeach



                            </select>


                        </div>





                        <div class="col-md-4">


                            <label>

                                Questionnaire Code *

                            </label>


                            <input type="text" name="questionnaire_code" class="form-control" required>


                        </div>





                        <div class="col-md-4">


                            <label>

                                Questionnaire Name *

                            </label>


                            <input type="text" name="questionnaire_name" class="form-control" required>


                        </div>



                    </div>




                    <hr>




                    <div class="row">



                        <div class="col-md-3">


                            <label>

                                Pass Percentage

                            </label>


                            <input type="number" name="pass_percentage" class="form-control" value="70">


                        </div>





                        <div class="col-md-9">


                            <label>

                                Remarks

                            </label>


                            <textarea name="remarks" class="form-control"></textarea>


                        </div>


                    </div>



                </div>




                <div class="card-footer">


                    <button class="btn btn-primary">

                        Save Questionnaire

                    </button>



                    <a href="{{ route('training-questionnaires.index') }}" class="btn btn-secondary">

                        Back

                    </a>


                </div>


            </form>



        </div>


    </div>


</x-app-layout>