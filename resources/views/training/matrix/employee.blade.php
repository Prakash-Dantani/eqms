<x-app-layout>


    <div class="page-header">

        <div>

            <h1 class="page-title">
                Employee Training Matrix
            </h1>


            <p class="page-subtitle">
                Training / Matrix / Employee
            </p>


        </div>

    </div>




    <div class="container-fluid">


        <div class="card">


            <div class="card-body">



                <form method="GET">


                    <div class="row">


                        <div class="col-md-4">


                            <input type="number" name="employee_id" class="form-control" placeholder="Employee ID"
                                value="{{ request('employee_id') }}">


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

                            <th>Training</th>

                            <th>Status</th>

                        </tr>


                    </thead>



                    <tbody>


                        @foreach($matrix as $item)


                        <tr>


                            <td>

                                {{ $loop->iteration }}

                            </td>


                            <td>

                                {{ $item['training_name'] }}

                            </td>



                            <td>


                                @if($item['status']=="Completed")


                                <span class="badge bg-success">

                                    Completed

                                </span>


                                @elseif($item['status']=="Expired")


                                <span class="badge bg-danger">

                                    Expired

                                </span>


                                @elseif($item['status']=="Failed")


                                <span class="badge bg-danger">

                                    Failed

                                </span>


                                @else


                                <span class="badge bg-warning">

                                    Pending

                                </span>


                                @endif



                            </td>


                        </tr>


                        @endforeach


                    </tbody>


                </table>



            </div>


        </div>


    </div>


</x-app-layout>