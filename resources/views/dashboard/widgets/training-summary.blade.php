@if(
in_array(
'training_summary',
$dashboardData['widgets']['availableWidgets'] ?? []
)
)


<div class="row">


    <div class="col-md-3 mb-3">


        <div class="card">


            <div class="card-body">


                <h6 class="text-muted">
                    Total Training
                </h6>


                <h2>
                    {{ 
                        $dashboardData['widgets']['trainingSummary']['total_training'] ?? 0
                    }}
                </h2>


            </div>


        </div>


    </div>





    <div class="col-md-3 mb-3">


        <div class="card">


            <div class="card-body">


                <h6 class="text-muted">
                    Completed Training
                </h6>


                <h2>
                    {{
                        $dashboardData['widgets']['trainingSummary']['completed'] ?? 0
                    }}
                </h2>


            </div>


        </div>


    </div>






    <div class="col-md-3 mb-3">


        <div class="card">


            <div class="card-body">


                <h6 class="text-muted">
                    Pending Training
                </h6>


                <h2>
                    {{
                        $dashboardData['widgets']['trainingSummary']['pending'] ?? 0
                    }}
                </h2>


            </div>


        </div>


    </div>






    <div class="col-md-3 mb-3">


        <div class="card">


            <div class="card-body">


                <h6 class="text-muted">
                    Compliance %
                </h6>


                <h2>

                    {{
                        $dashboardData['widgets']['trainingSummary']['compliance'] ?? 0
                    }} %

                </h2>


            </div>


        </div>


    </div>



</div>





<div class="row">



    <div class="col-md-4 mb-3">


        <div class="card">


            <div class="card-body">


                <h6 class="text-muted">
                    Active Requirements
                </h6>


                <h3>

                    {{
                        $dashboardData['widgets']['trainingSummary']['active_requirements'] ?? 0
                    }}

                </h3>


            </div>


        </div>


    </div>





    <div class="col-md-4 mb-3">


        <div class="card">


            <div class="card-body>


                <h6 class=" text-muted">
                Failed Training
                </h6>


                <h3>

                    {{
                        $dashboardData['widgets']['trainingSummary']['failed'] ?? 0
                    }}

                </h3>


            </div>


        </div>


    </div>






    <div class="col-md-4 mb-3">


        <div class="card">


            <div class="card-body">


                <h6 class="text-muted">
                    Expired Certificates
                </h6>


                <h3>

                    {{
                        $dashboardData['widgets']['trainingSummary']['expired'] ?? 0
                    }}

                </h3>


            </div>


        </div>


    </div>



</div>


@endif