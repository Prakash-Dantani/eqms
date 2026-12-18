<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Training Exams</h1>
            <p class="page-subtitle">Training / Training Exams</p>
        </div>


        @if(\App\Helpers\PermissionHelper::can('training-exam.create'))

        <a href="{{ route('training-exams.create') }}" class="btn btn-primary">

            <i class="fas fa-plus"></i>

            Create Exam

        </a>

        @endif


    </div>



    <div class="container-fluid">


        <div class="card">


            <div class="card-body">


                <form method="GET">


                    <div class="row">


                        <div class="col-md-4">


                            <input type="text" name="search" class="form-control" placeholder="Search Exam"
                                value="{{ request('search') }}">


                        </div>



                        <div class="col-md-2">


                            <button class="btn btn-primary">

                                Search

                            </button>


                        </div>


                    </div>


                </form>



                <hr>



                <table class="table table-bordered">


                    <thead class="table-dark">

                        <tr>

                            <th>#</th>

                            <th>Exam Code</th>

                            <th>Exam Name</th>

                            <th>Schedule</th>

                            <th>Status</th>

                            <th>Action</th>

                        </tr>


                    </thead>



                    <tbody>


                        @foreach($exams as $exam)


                        <tr>


                            <td>

                                {{ $loop->iteration }}

                            </td>


                            <td>

                                {{ $exam->exam_code }}

                            </td>



                            <td>

                                {{ $exam->exam_name }}

                            </td>



                            <td>

                                {{ $exam->schedule->training_name ?? '-' }}

                            </td>



                            <td>


                                @if($exam->status == 'Published')

                                <span class="badge bg-success">

                                    Published

                                </span>


                                @elseif($exam->status == 'Draft')

                                <span class="badge bg-warning">

                                    Draft

                                </span>


                                @else


                                <span class="badge bg-secondary">

                                    {{ $exam->status }}

                                </span>


                                @endif


                            </td>



                            <td>


                                <a href="{{ route('training-exams.show',$exam->exam_id) }}" class="btn btn-sm btn-info">

                                    View

                                </a>



                                @if($exam->status == 'Draft')

                                @if(\App\Helpers\PermissionHelper::can('training-exam.publish'))

                                <form method="POST" action="{{ route('training-exams.publish',$exam->exam_id) }}"
                                    style="display:inline">


                                    @csrf


                                    <button class="btn btn-sm btn-success">

                                        Publish

                                    </button>


                                </form>

                                @endif

                                @endif



                            </td>


                        </tr>


                        @endforeach


                    </tbody>


                </table>



                {{ $exams->links() }}


            </div>


        </div>


    </div>


</x-app-layout>