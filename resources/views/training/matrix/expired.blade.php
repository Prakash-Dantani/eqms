<x-app-layout>


    <div class="page-header">


        <div>

            <h1 class="page-title">

                Expired Training

            </h1>


            <p class="page-subtitle">

                Training / Matrix / Expired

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

                            <th>Certificate No</th>

                            <th>Training</th>

                            <th>Expiry Date</th>

                            <th>Status</th>


                        </tr>


                    </thead>



                    <tbody>


                        @foreach($certificates as $certificate)


                        <tr>


                            <td>

                                {{ $loop->iteration }}

                            </td>


                            <td>

                                {{ $certificate->certificate_no }}

                            </td>



                            <td>

                                {{ $certificate->allocation->training->training_name ?? '-' }}

                            </td>



                            <td>

                                {{ $certificate->valid_until }}

                            </td>



                            <td>


                                <span class="badge bg-danger">

                                    Expired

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