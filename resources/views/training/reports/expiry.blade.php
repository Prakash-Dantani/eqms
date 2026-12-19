<x-app-layout>


    <div class="page-header">

        <div>

            <h1 class="page-title">
                Certificate Expiry Report
            </h1>

            <p class="page-subtitle">
                Training / Reports / Expiry
            </p>

        </div>

    </div>



    <div class="card">

        <div class="card-body">

            <a href="{{ route('training-reports.export.excel','expiry') }}" class="btn btn-success">
                Excel
            </a>


            <a href="{{ route('training-reports.export.pdf','expiry') }}" class="btn btn-danger">
                PDF
            </a>

            <table class="table table-bordered">


                <thead>

                    <tr>

                        <th>
                            Employee
                        </th>

                        <th>
                            Training
                        </th>

                        <th>
                            Expiry Date
                        </th>

                        <th>
                            Status
                        </th>

                    </tr>


                </thead>



                <tbody>


                    @foreach($data as $row)


                    <tr>


                        <td>

                            {{ $row->employee->name ?? '' }}

                        </td>


                        <td>

                            {{ $row->allocation->training->training_name ?? '' }}

                        </td>


                        <td>

                            {{ $row->valid_until }}

                        </td>


                        <td>

                            @if($row->valid_until < now()) <span class="badge bg-danger">
                                Expired
                                </span>

                                @else

                                <span class="badge bg-success">
                                    Valid
                                </span>

                                @endif


                        </td>


                    </tr>


                    @endforeach


                </tbody>


            </table>


        </div>

    </div>



</x-app-layout>