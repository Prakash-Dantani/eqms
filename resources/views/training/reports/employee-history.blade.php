<x-app-layout>


    <div class="page-header">

        <div>

            <h1 class="page-title">
                Employee Training History
            </h1>

            <p class="page-subtitle">
                Training / Reports / Employee History
            </p>

        </div>

    </div>



    <div class="card">

        <div class="card-body">


            <form method="GET">


                <select name="employee_id" class="form-control mb-3">


                    <option value="">
                        Select Employee
                    </option>


                    @foreach($employees as $employee)

                    <option value="{{ $employee->id }}">

                        {{ $employee->name }}

                    </option>

                    @endforeach


                </select>


                <button class="btn btn-primary">

                    Search

                </button>


            </form>


            <a href="{{ route('training-reports.export.excel','employee-history') }}" class="btn btn-success">
                Excel
            </a>


            <a href="{{ route('training-reports.export.pdf','employee-history') }}" class="btn btn-danger">
                PDF
            </a>

            <table class="table table-bordered mt-4">


                <thead>

                    <tr>

                        <th>
                            Training
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Date
                        </th>

                    </tr>

                </thead>



                <tbody>


                    @foreach($data as $row)


                    <tr>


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