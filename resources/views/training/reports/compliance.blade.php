<x-app-layout>


    <div class="page-header">

        <div>

            <h1 class="page-title">
                Training Compliance Report
            </h1>

            <p class="page-subtitle">
                Training / Reports / Compliance
            </p>

        </div>

    </div>




    <div class="card">

        <div class="card-body">


            <form method="GET" action="{{ route('training-reports.compliance') }}">


                <div class="row">


                    <div class="col-md-4">

                        <select name="department_id" class="form-control">


                            <option value="">
                                All Departments
                            </option>


                            @foreach($departments as $department)

                            <option value="{{ $department->id }}">

                                {{ $department->department_name }}

                            </option>

                            @endforeach


                        </select>


                    </div>



                    <div class="col-md-2">

                        <button class="btn btn-primary">

                            Search

                        </button>

                    </div>


                </div>


            </form>



            <hr>



            <div class="row">
                <!-- <a href="{{ route('training-reports.export.excel','compliance') }}" class="btn btn-success">
                    Excel
                </a>


                <a href="{{ route('training-reports.export.pdf','compliance') }}" class="btn btn-danger">
                    PDF
                </a> -->

                <div class="col-md-4">

                    <div class="card">

                        <div class="card-body text-center">

                            <h6>Total Required</h6>

                            <h2>
                                {{ $data['total'] ?? 0 }}
                            </h2>

                        </div>

                    </div>

                </div>



                <div class="col-md-4">

                    <div class="card">

                        <div class="card-body text-center">

                            <h6>Completed</h6>

                            <h2>
                                {{ $data['completed'] ?? 0 }}
                            </h2>

                        </div>

                    </div>

                </div>




                <div class="col-md-4">

                    <div class="card">

                        <div class="card-body text-center">

                            <h6>Compliance %</h6>

                            <h2>
                                {{ $data['percentage'] ?? 0 }}%
                            </h2>

                        </div>

                    </div>

                </div>


            </div>


        </div>

    </div>


</x-app-layout>