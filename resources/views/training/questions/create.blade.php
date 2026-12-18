<x-app-layout>

    <div class="page-header">
        <div>
            <h1 class="page-title">Training Questions</h1>
            <p class="page-subtitle">Training / Add Questions</p>
        </div>

    </div>

    <div class="container-fluid">


        <div class="card">


            <div class="card-header">

                <h4>

                    Create Training Question

                </h4>

            </div>



            <form method="POST" action="{{ route('training-questions.store') }}">


                @csrf


                <div class="card-body">


                    <div class="mb-3">

                        <label>

                            Question

                        </label>


                        <textarea name="question_text" class="form-control" required></textarea>


                    </div>



                    <div class="row">


                        <div class="col-md-4">

                            <label>

                                Question Type

                            </label>


                            <select name="question_type" class="form-control">


                                <option value="MCQ">
                                    MCQ
                                </option>


                                <option value="TRUE_FALSE">
                                    True / False
                                </option>


                                <option value="YES_NO">
                                    Yes / No
                                </option>


                                <option value="MULTIPLE_ANSWER">
                                    Multiple Answer
                                </option>


                                <option value="SHORT_ANSWER">
                                    Short Answer
                                </option>


                                <option value="NUMERIC">
                                    Numeric
                                </option>


                            </select>


                        </div>



                        <div class="col-md-2">

                            <label>

                                Marks

                            </label>


                            <input type="number" name="marks" class="form-control" value="1">


                        </div>


                    </div>



                    <hr>


                    <h5>

                        Options

                    </h5>


                    <div id="options">


                        <div class="row mb-2">


                            <div class="col-md-8">

                                <input type="text" name="options[]" class="form-control" placeholder="Option">

                            </div>


                            <div class="col-md-2">

                                <input type="checkbox" name="correct_options[]" value="0">

                                Correct


                            </div>


                        </div>


                    </div>



                    <button type="button" class="btn btn-secondary" onclick="addOption()">

                        Add Option

                    </button>



                </div>



                <div class="card-footer">


                    <button class="btn btn-primary">

                        Save

                    </button>


                </div>


            </form>


        </div>


    </div>



    <script>
    let count = 1;


    function addOption() {


        let html = `

<div class="row mb-2">

<div class="col-md-8">

<input type="text"
name="options[]"
class="form-control"
placeholder="Option">

</div>


<div class="col-md-2">

<input type="checkbox"
name="correct_options[]"
value="${count}">

Correct

</div>

</div>

`;


        document.getElementById('options').insertAdjacentHTML('beforeend', html);


        count++;

    }
    </script>

</x-app-layout>