<x-app-layout>

    <div class="page-header">
        <div>
            <h1 class="page-title">Training Questions</h1>
            <p class="page-subtitle">Training / Edit Questions</p>
        </div>

    </div>


    <div class="container-fluid">


        <form method="POST" action="{{ route('training-questions.update',$question->question_id) }}">


            @csrf

            @method('PUT')


            <div class="card">


                <div class="card-header">

                    Edit Question

                </div>



                <div class="card-body">


                    <textarea name="question_text" class="form-control mb-3">

{{ $question->question_text }}

</textarea>



                    <select name="question_type" class="form-control mb-3">


                        <option value="{{ $question->question_type }}">

                            {{ $question->question_type }}

                        </option>


                    </select>



                    <input type="number" name="marks" class="form-control" value="{{ $question->marks }}">



                </div>



                <div class="card-footer">

                    <button class="btn btn-primary">

                        Update

                    </button>

                </div>


            </div>


        </form>


    </div>


</x-app-layout>