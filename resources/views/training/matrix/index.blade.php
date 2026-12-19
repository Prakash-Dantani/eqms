<x-app-layout>

    <div class="page-header">

        <div>

            <h1 class="page-title">
                Training Matrix
            </h1>

            <p class="page-subtitle">
                Training / Matrix Dashboard
            </p>

        </div>


    </div>




    <div class="container-fluid">


        <div class="row">



            <div class="col-md-3">


                <div class="card">


                    <div class="card-body text-center">


                        <h5>

                            Employee Matrix

                        </h5>


                        <a href="{{ route('training-matrix.employee') }}" class="btn btn-primary">

                            View

                        </a>


                    </div>


                </div>


            </div>




            <div class="col-md-3">


                <div class="card">


                    <div class="card-body text-center">


                        <h5>

                            Department Compliance

                        </h5>


                        <a href="{{ route('training-matrix.department') }}" class="btn btn-primary">

                            View

                        </a>


                    </div>


                </div>


            </div>





            <div class="col-md-3">


                <div class="card">


                    <div class="card-body text-center">


                        <h5>

                            Pending Training

                        </h5>


                        <a href="{{ route('training-matrix.pending') }}" class="btn btn-warning">

                            View

                        </a>


                    </div>


                </div>


            </div>





            <div class="col-md-3">


                <div class="card">


                    <div class="card-body text-center">


                        <h5>

                            Expired Training

                        </h5>


                        <a href="{{ route('training-matrix.expired') }}" class="btn btn-danger">

                            View

                        </a>


                    </div>


                </div>


            </div>



        </div>


    </div>


</x-app-layout>