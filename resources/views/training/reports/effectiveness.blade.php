<x-app-layout>


    <div class="page-header">

        <div>

            <h1 class="page-title">
                Training Effectiveness Report
            </h1>


            <p class="page-subtitle">
                Training / Reports / Effectiveness
            </p>


        </div>

    </div>




    <div class="card">

        <div class="card-body">


            <form method="GET">


                <select name="training_id" class="form-control mb-3">


                    <option value="">
                        All Training
                    </option>



                    @foreach($trainings as $training)

                    <option value="{{ $training->id }}">

                        {{ $training->training_name }}

                    </option>


                    @endforeach


                </select>



                <button class="btn btn-primary">

                    Search

                </button>


            </form>



            <hr>




            <div class="row">

                <div class="col-md-4">
                    <a href="{{ route('training-reports.export.excel','effectiveness') }}" class="btn btn-success">
                        Excel
                    </a>


                    <a href="{{ route('training-reports.export.pdf','effectiveness') }}" class="btn btn-danger">
                        PDF
                    </a>
                </div>
            </div>

            <div class="row">

                <div class="col-md-4">

                    <div class="card">

                        <div class="card-body text-center">

                            <h6>Total Participants</h6>

                            <h2>
                                {{ $data['total_participants'] ?? 0 }}
                            </h2>

                        </div>

                    </div>

                </div>




                <div class="col-md-4">

                    <div class="card">

                        <div class="card-body text-center">

                            <h6>Pass Percentage</h6>

                            <h2>
                                {{ $data['pass_percentage'] ?? 0 }}%
                            </h2>

                        </div>

                    </div>

                </div>



                <div class="col-md-4">

                    <div class="card">

                        <div class="card-body text-center">

                            <h6>Average Score</h6>

                            <h2>
                                {{ $data['average_score'] ?? 0 }}
                            </h2>

                        </div>

                    </div>

                </div>



            </div>



        </div>

    </div>



</x-app-layout>