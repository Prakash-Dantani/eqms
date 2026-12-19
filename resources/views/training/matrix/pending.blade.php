<x-app-layout>


    <div class="page-header">


        <div>

            <h1 class="page-title">

                Pending Training

            </h1>


            <p class="page-subtitle">

                Training / Matrix / Pending

            </p>


        </div>


    </div>




    <div class="container-fluid">


        <div class="card">


            <div class="card-body">


                <table class="table table-bordered">


                    <thead class="table-dark">


                        <tr>

                            <th>#</th>

                            <th>Training</th>

                            <th>Type</th>

                            <th>Status</th>


                        </tr>


                    </thead>



                    <tbody>


                        @foreach($trainings as $training)


                        <tr>


                            <td>

                                {{ $loop->iteration }}

                            </td>


                            <td>

                                {{ $training->training->training_name ?? '-' }}

                            </td>


                            <td>

                                {{ $training->requirement_type }}

                            </td>


                            <td>


                                <span class="badge bg-warning">

                                    Pending

                                </span>


                            </td>


                        </tr>


                        @endforeach


                    </tbody>


                </table>



            </div>


        </div>


    </div>


</x-app-layout>