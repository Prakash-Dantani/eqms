<x-app-layout>

    <div class="page-header">

        <div>

            <h1 class="page-title">
                Training Exam Details
            </h1>

            <p class="page-subtitle">
                Training / Training Exams / View
            </p>

        </div>


    </div>



    <div class="container-fluid">


        <div class="card">


            <div class="card-header d-flex justify-content-between">


                <div>

                    <h4>

                        {{ $exam->exam_name }}

                    </h4>


                    <span class="badge bg-info">

                        {{ $exam->exam_code }}

                    </span>


                    <span class="badge bg-secondary">

                        {{ $exam->status }}

                    </span>


                </div>




                <div>


                    @if($exam->status == 'Draft')

                    @if(\App\Helpers\PermissionHelper::can('training-exam.publish'))


                    <form method="POST" action="{{ route('training-exams.publish',$exam->exam_id) }}"
                        style="display:inline">

                        @csrf

                        <button class="btn btn-success">

                            Publish Exam

                        </button>


                    </form>


                    @endif

                    @endif




                    @if($exam->status == 'Published')

                    @if(\App\Helpers\PermissionHelper::can('training-exam.close'))


                    <form method="POST" action="{{ route('training-exams.close',$exam->exam_id) }}"
                        style="display:inline">


                        @csrf


                        <button class="btn btn-danger">

                            Close Exam

                        </button>


                    </form>


                    @endif

                    @endif



                </div>



            </div>





            <div class="card-body">



                <div class="row mb-3">


                    <div class="col-md-4">

                        <strong>

                            Training Schedule:

                        </strong>

                        {{ $exam->schedule->training_name ?? '-' }}

                    </div>



                    <div class="col-md-4">

                        <strong>

                            Questionnaire:

                        </strong>

                        {{ $exam->questionnaire->questionnaire_name ?? '-' }}

                    </div>



                    <div class="col-md-4">

                        <strong>

                            Duration:

                        </strong>

                        {{ $exam->duration_minutes }} Minutes

                    </div>


                </div>



                <hr>



                <h5>

                    Question Snapshot

                </h5>



                <table class="table table-bordered">


                    <thead class="table-dark">

                        <tr>

                            <th>#</th>

                            <th>Question</th>

                            <th>Type</th>

                            <th>Marks</th>

                        </tr>

                    </thead>



                    <tbody>


                        @foreach($exam->questions as $question)


                        <tr>


                            <td>

                                {{ $question->sequence_no }}

                            </td>


                            <td>

                                {{ $question->question_text }}

                            </td>


                            <td>

                                {{ $question->question_type }}

                            </td>


                            <td>

                                {{ $question->marks }}

                            </td>


                        </tr>


                        @endforeach


                    </tbody>


                </table>



            </div>


        </div>


    </div>


</x-app-layout>