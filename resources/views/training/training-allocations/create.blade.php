<x-app-layout>

    <div class="page-header">
        <div>
            <h1 class="page-title">Training Allocation</h1>
            <p class="page-subtitle">DMS / Training Allocation</p>
        </div>

    </div>
    <div class="container-fluid">


        <div class="card">


            <div class="card-header">


                <h4>

                    <i class="fas fa-users"></i>

                    Allocate Employees

                </h4>


            </div>





            <form method="POST" action="{{ route('training-allocations.store') }}">


                @csrf



                <div class="card-body">



                    <div class="row">


                        <div class="col-md-6">


                            <label>

                                Training Schedule *

                            </label>



                            <select name="training_schedule_id" class="form-control" required>


                                <option value="">

                                    Select Schedule

                                </option>



                                @foreach($schedules as $schedule)


                                <option value="{{ $schedule->training_schedule_id }}">


                                    {{ 
$schedule->trainingMaster->training_name
}}


                                    -

                                    {{ 
date(
'd-m-Y',
strtotime($schedule->training_date)
)
}}


                                </option>


                                @endforeach



                            </select>


                        </div>



                    </div>





                    <hr>




                    <h5>

                        Select Employees

                    </h5>



                    <div class="row">



                        @foreach($employees as $employee)


                        <div class="col-md-3 mb-2">


                            <div class="form-check">


                                <input class="form-check-input" type="checkbox" name="employees[]"
                                    value="{{ $employee->id }}" id="emp{{ $employee->id }}">


                                <label class="form-check-label" for="emp{{ $employee->id }}">


                                    {{ $employee->name }}


                                </label>


                            </div>


                        </div>


                        @endforeach



                    </div>



                </div>




                <div class="card-footer">


                    <button class="btn btn-primary">


                        Allocate


                    </button>



                    <a href="{{ route('training-allocations.index') }}" class="btn btn-secondary">


                        Back


                    </a>


                </div>


            </form>



        </div>


    </div>









</x-app-layout>