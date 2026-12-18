<x-app-layout>

    <div class="page-header">
        <div>
            <h1 class="page-title">Training Questions</h1>
            <p class="page-subtitle">Training / Questionnaire Detail</p>
        </div>

    </div>


    <div class="container-fluid">



        <div class="card">


            <div class="card-header d-flex justify-content-between">


                <div>


                    <h4>

                        {{ $questionnaire->questionnaire_name }}

                    </h4>


                    <span class="badge bg-info">

                        Version {{ $questionnaire->version_no }}

                    </span>



                    <span class="badge bg-secondary">

                        {{ $questionnaire->status }}

                    </span>


                </div>




                <div>



                    @if($questionnaire->status == 'Draft')


                    <form method="POST"
                        action="{{ route('training-questionnaires.approve',$questionnaire->questionnaire_id) }}"
                        style="display:inline">


                        @csrf


                        <button class="btn btn-success">

                            Approve

                        </button>


                    </form>


                    @endif






                    @if($questionnaire->status == 'Approved')


                    <form method="POST"
                        action="{{ route('training-questionnaires.effective',$questionnaire->questionnaire_id) }}"
                        style="display:inline">


                        @csrf


                        <button class="btn btn-primary">

                            Make Effective

                        </button>


                    </form>


                    @endif






                    @if($questionnaire->status == 'Effective')


                    <form method="POST"
                        action="{{ route('training-questionnaires.retire',$questionnaire->questionnaire_id) }}"
                        style="display:inline">


                        @csrf


                        <button class="btn btn-danger">

                            Retire

                        </button>


                    </form>


                    @endif




                    <form method="POST"
                        action="{{ route('training-questionnaires.new-version',$questionnaire->questionnaire_id) }}"
                        style="display:inline">


                        @csrf


                        <button class="btn btn-warning">

                            New Version

                        </button>


                    </form>



                </div>



            </div>






            <div class="card-body">



                <div class="row mb-3">


                    <div class="col-md-4">


                        <strong>

                            Training:

                        </strong>


                        {{ $questionnaire->trainingMaster->training_name }}


                    </div>



                    <div class="col-md-4">


                        <strong>

                            Pass Percentage:

                        </strong>


                        {{ $questionnaire->pass_percentage }}%


                    </div>




                    <div class="col-md-4">


                        <strong>

                            Created:

                        </strong>


                        {{ $questionnaire->created_at->format('d-m-Y H:i') }}


                    </div>


                </div>





                <hr>




                <h5>

                    Attached Questions

                </h5>




                <table class="table table-bordered">


                    <thead class="table-dark">


                        <tr>


                            <th width="80">

                                No

                            </th>


                            <th>

                                Question

                            </th>


                            <th>

                                Type

                            </th>


                            <th>

                                Marks

                            </th>


                        </tr>


                    </thead>




                    <tbody>


                        @forelse($questionnaire->questions as $item)


                        <tr>


                            <td>

                                {{ $item->sequence_no }}

                            </td>



                            <td>

                                {{ $item->question->question_text }}

                            </td>



                            <td>

                                {{ $item->question->question_type }}

                            </td>



                            <td>

                                {{ $item->marks }}

                            </td>



                        </tr>


                        @empty


                        <tr>


                            <td colspan="4" class="text-center text-danger">


                                No Question Attached


                            </td>


                        </tr>


                        @endforelse



                    </tbody>


                </table>



                <hr>




                @if($questionnaire->status == 'Draft')



                <h5>

                    Attach Questions

                </h5>



                <form method="POST"
                    action="{{ route('training-questionnaires.attach',$questionnaire->questionnaire_id) }}">


                    @csrf




                    <table class="table table-bordered">


                        <thead>


                            <tr>


                                <th>

                                    Select

                                </th>


                                <th>

                                    Question

                                </th>


                                <th>

                                    Type

                                </th>


                                <th>

                                    Marks

                                </th>


                            </tr>


                        </thead>




                        <tbody>



                            @foreach($questions as $question)



                            <tr>



                                <td>


                                    <input type="checkbox" name="questions[{{ $loop->index }}][question_id]"
                                        value="{{ $question->question_id }}">



                                </td>




                                <td>


                                    {{ $question->question_text }}


                                </td>




                                <td>


                                    {{ $question->question_type }}


                                </td>




                                <td>


                                    <input type="number" name="questions[{{ $loop->index }}][marks]"
                                        value="{{ $question->marks }}" class="form-control">


                                </td>



                            </tr>



                            @endforeach



                        </tbody>



                    </table>




                    <button class="btn btn-primary">

                        Attach Selected Questions

                    </button>



                </form>


                @endif



            </div>



        </div>



    </div>

</x-app-layout>