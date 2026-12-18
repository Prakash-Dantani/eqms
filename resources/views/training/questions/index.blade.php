<x-app-layout>

    <div class="page-header">
        <div>
            <h1 class="page-title">Training Questions</h1>
            <p class="page-subtitle">Training / Training Questions</p>
        </div>

        @if(\App\Helpers\PermissionHelper::can('training-questionnaire.create'))
        <a href="{{ route('training-questions.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i>
            Add Question
        </a>

        @endif
    </div>

    <div class="container-fluid">


        <div class="card">

            <div class="card-body">


                <form method="GET">

                    <div class="row">

                        <div class="col-md-4">

                            <input type="text" name="search" class="form-control" placeholder="Search Question"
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

                            <th>Question</th>

                            <th>Type</th>

                            <th>Marks</th>

                            <th>Status</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>


                        @foreach($questions as $question)


                        <tr>

                            <td>{{ $loop->iteration }}</td>


                            <td>

                                {{ $question->question_text }}

                            </td>


                            <td>

                                {{ $question->question_type }}

                            </td>


                            <td>

                                {{ $question->marks }}

                            </td>


                            <td>

                                @if($question->is_active)

                                <span class="badge bg-success">

                                    Active

                                </span>

                                @else

                                <span class="badge bg-danger">

                                    Inactive

                                </span>

                                @endif

                            </td>


                            <td>

                                @if(\App\Helpers\PermissionHelper::can('training-questionnaire.edit'))
                                <a href="{{ route('training-questions.edit',$question->question_id) }}"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                                @endif


                                @if(\App\Helpers\PermissionHelper::can('training-questionnaire.delete'))
                                <form method="POST"
                                    action="{{ route('training-questions.destroy',$question->question_id) }}"
                                    style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete Question?')">
                                        Delete
                                    </button>
                                </form>
                                @endif


                            </td>


                        </tr>


                        @endforeach


                    </tbody>


                </table>


                {{ $questions->links() }}


            </div>

        </div>


    </div>

</x-app-layout>