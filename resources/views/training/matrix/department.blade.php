<x-app-layout>


    <div class="page-header">


        <div>

            <h1 class="page-title">

                Department Training Compliance

            </h1>


            <p class="page-subtitle">

                Training / Matrix / Department

            </p>


        </div>


    </div>




    <div class="container-fluid">


        <div class="card">


            <div class="card-body">


                <form method="GET">


                    <div class="row">


                        <div class="col-md-4">


                            <input type="number" name="department_id" class="form-control" placeholder="Department ID">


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

                            <th>Total Requirement</th>

                            <th>Completed</th>

                            <th>Pending</th>

                            <th>Compliance %</th>


                        </tr>


                    </thead>



                    <tbody>


                        <tr>


                            <td>

                                {{ $data['total'] ?? 0 }}

                            </td>


                            <td>

                                {{ $data['completed'] ?? 0 }}

                            </td>


                            <td>

                                {{ $data['pending'] ?? 0 }}

                            </td>


                            <td>


                                <span class="badge bg-success">

                                    {{ $data['percentage'] ?? 0 }} %

                                </span>


                            </td>


                        </tr>


                    </tbody>


                </table>



            </div>


        </div>


    </div>



</x-app-layout>