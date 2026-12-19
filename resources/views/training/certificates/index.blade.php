<x-app-layout>

    <div class="page-header">

        <div>

            <h1 class="page-title">
                Training Certificates
            </h1>

            <p class="page-subtitle">
                Training / Certificates
            </p>

        </div>

    </div>



    <div class="container-fluid">


        <div class="card">


            <div class="card-body">


                <form method="GET">


                    <div class="row">


                        <div class="col-md-4">


                            <input type="text" name="search" class="form-control" placeholder="Search Certificate No"
                                value="{{ request('search') }}">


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

                            <th>Certificate No</th>

                            <th>Training</th>

                            <th>Issued Date</th>

                            <th>Status</th>

                            <th>Action</th>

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

                                {{ $certificate->certificate_title }}

                            </td>



                            <td>

                                {{ \Carbon\Carbon::parse($certificate->issued_date)->format('d-m-Y') }}

                            </td>



                            <td>


                                @if($certificate->status == 'Generated')


                                <span class="badge bg-success">

                                    Generated

                                </span>


                                @else


                                <span class="badge bg-danger">

                                    Revoked

                                </span>


                                @endif


                            </td>



                            <td>


                                <a href="{{ route('training-certificates.show',$certificate->certificate_id) }}"
                                    class="btn btn-sm btn-info">


                                    View


                                </a>



                            </td>


                        </tr>


                        @endforeach


                    </tbody>


                </table>



                {{ $certificates->links() }}



            </div>


        </div>


    </div>


</x-app-layout>