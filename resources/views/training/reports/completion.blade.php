<x-app-layout>

    <div class="page-header">
        <div>
            <h1 class="page-title">Training Completion Report</h1>
            <p class="page-subtitle">Training / Reports / Completion</p>
        </div>
    </div>


    <div class="card">

        <div class="card-body">


            <form method="GET" action="{{ route('training-reports.completion') }}" class="row g-3 mb-4">


                <div class="col-md-4">

                    <label class="form-label">
                        Training
                    </label>

                    <select name="training_id" class="form-control">

                        <option value="">
                            All Training
                        </option>

                        @foreach($trainings as $training)

                        <option value="{{ $training->id }}">
                            {{ $training->training_name }}
                        </option>

                        @endforeach

                    </select>

                </div>



                <div class="col-md-4">

                    <label class="form-label">
                        Employee
                    </label>

                    <select name="employee_id" class="form-control">

                        <option value="">
                            All Employee
                        </option>


                        @foreach($employees as $employee)

                        <option value="{{ $employee->id }}">
                            {{ $employee->name }}
                        </option>

                        @endforeach


                    </select>

                </div>



                <div class="col-md-4">

                    <label class="form-label">
                        Status
                    </label>

                    <select name="status" class="form-control">

                        <option value="">
                            All
                        </option>

                        <option value="Completed">
                            Completed
                        </option>

                        <option value="Pending">
                            Pending
                        </option>


                    </select>

                </div>



                <div class="col-md-12">

                    <button class="btn btn-primary">
                        Search
                    </button>

                </div>


            </form>


            <a href="{{ route('training-reports.export.excel','completion') }}" class="btn btn-success">
                Excel
            </a>


            <a href="{{ route('training-reports.export.pdf','completion') }}" class="btn btn-danger">
                PDF
            </a>

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>Employee</th>

                        <th>Training</th>

                        <th>Status</th>

                        <th>Date</th>

                    </tr>

                </thead>


                <tbody>


                    @foreach($data as $row)

                    <tr>

                        <td>
                            {{ $row->employee->name ?? '' }}
                        </td>


                        <td>
                            {{ $row->training->training_name ?? '' }}
                        </td>


                        <td>
                            {{ $row->status }}
                        </td>


                        <td>
                            {{ $row->created_at?->format('d-m-Y') }}
                        </td>


                    </tr>


                    @endforeach


                </tbody>

            </table>


        </div>

    </div>


</x-app-layout>