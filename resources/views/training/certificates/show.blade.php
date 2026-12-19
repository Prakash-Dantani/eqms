<x-app-layout>


    <div class="page-header">


        <div>

            <h1 class="page-title">

                Certificate Details

            </h1>


            <p class="page-subtitle">

                Training / Certificates / View

            </p>


        </div>


    </div>




    <div class="container-fluid">


        <div class="card">


            <div class="card-body">



                <div class="row">


                    <div class="col-md-6">


                        <strong>

                            Certificate No:

                        </strong>


                        {{ $certificate->certificate_no }}


                    </div>



                    <div class="col-md-6">


                        <strong>

                            Status:

                        </strong>


                        @if($certificate->status == 'Generated')


                        <span class="badge bg-success">

                            Generated

                        </span>


                        @else


                        <span class="badge bg-danger">

                            Revoked

                        </span>


                        @endif



                    </div>


                </div>




                <hr>



                <div class="row">


                    <div class="col-md-6">


                        <strong>

                            Training:

                        </strong>


                        {{ $certificate->certificate_title }}



                    </div>



                    <div class="col-md-6">


                        <strong>

                            Issued Date:

                        </strong>


                        {{ \Carbon\Carbon::parse($certificate->issued_date)->format('d-m-Y') }}



                    </div>


                </div>




                <hr>




                @if($certificate->status == 'Generated')


                @if(\App\Helpers\PermissionHelper::can('training-certificate.revoke'))


                <form method="POST" action="{{ route('training-certificates.revoke',$certificate->certificate_id) }}">


                    @csrf



                    <div class="row">


                        <div class="col-md-8">


                            <textarea name="reason" class="form-control" placeholder="Revocation reason"
                                required></textarea>


                        </div>


                        <div class="col-md-4">


                            <button class="btn btn-danger">

                                Revoke Certificate

                            </button>


                        </div>


                    </div>



                </form>


                @endif


                @endif




            </div>


        </div>


    </div>


</x-app-layout>