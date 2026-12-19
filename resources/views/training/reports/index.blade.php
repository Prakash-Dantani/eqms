<x-app-layout>

    <div class="page-header">

        <div>

            <h1 class="page-title">
                Training Reports
            </h1>

            <p class="page-subtitle">
                Training / Reports
            </p>

        </div>

    </div>


    <div class="row">


        <div class="col-md-4 mb-3">


            <div class="card">


                <div class="card-body">


                    <h5>
                        Training Completion Report
                    </h5>


                    <p class="text-muted">
                        View employee training completion status.
                    </p>


                    <a href="{{ route('training-reports.completion') }}" class="btn btn-primary">

                        View Report

                    </a>


                </div>


            </div>


        </div>





        <div class="col-md-4 mb-3">


            <div class="card">


                <div class="card-body">


                    <h5>
                        Training Compliance Report
                    </h5>


                    <p class="text-muted">
                        Department wise training compliance.
                    </p>


                    <a href="{{ route('training-reports.compliance') }}" class="btn btn-primary">

                        View Report

                    </a>


                </div>


            </div>


        </div>





        <div class="col-md-4 mb-3">


            <div class="card">


                <div class="card-body">


                    <h5>
                        Employee Training History
                    </h5>


                    <p class="text-muted">
                        Complete employee training history.
                    </p>


                    <a href="{{ route('training-reports.employee-history') }}" class="btn btn-primary">

                        View Report

                    </a>


                </div>


            </div>


        </div>





        <div class="col-md-4 mb-3">


            <div class="card">


                <div class="card-body">


                    <h5>
                        Certificate Expiry Report
                    </h5>


                    <p class="text-muted">
                        Track upcoming certificate expiry.
                    </p>


                    <a href="{{ route('training-reports.expiry') }}" class="btn btn-primary">

                        View Report

                    </a>


                </div>


            </div>


        </div>





        <div class="col-md-4 mb-3">


            <div class="card">


                <div class="card-body">


                    <h5>
                        Training Effectiveness
                    </h5>


                    <p class="text-muted">
                        Training performance analysis.
                    </p>


                    <a href="{{ route('training-reports.effectiveness') }}" class="btn btn-primary">

                        View Report

                    </a>


                </div>


            </div>


        </div>



    </div>


</x-app-layout>