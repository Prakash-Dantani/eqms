@if(
in_array(
'document_summary',
$dashboardData['widgets']['availableWidgets'] ?? []
)
)


<div class="row">


    <div class="col-md-3 mb-3">


        <div class="card">


            <div class="card-body">


                <h6 class="text-muted">
                    Total Documents
                </h6>


                <h2>

                    {{
                    $dashboardData['widgets']['dmsSummary']['total_documents'] ?? 0
                    }}

                </h2>


            </div>


        </div>


    </div>





    <div class="col-md-3 mb-3">


        <div class="card">


            <div class="card-body">


                <h6 class="text-muted">
                    Pending Approval
                </h6>


                <h2>

                    {{
                    $dashboardData['widgets']['dmsSummary']['pending_approval'] ?? 0
                    }}

                </h2>


            </div>


        </div>


    </div>





    <div class="col-md-3 mb-3">


        <div class="card">


            <div class="card-body">


                <h6 class="text-muted">
                    Approved Documents
                </h6>


                <h2>

                    {{
                    $dashboardData['widgets']['dmsSummary']['approved_documents'] ?? 0
                    }}

                </h2>


            </div>


        </div>


    </div>





    <div class="col-md-3 mb-3">


        <div class="card">


            <div class="card-body">


                <h6 class="text-muted">
                    Draft Documents
                </h6>


                <h2>

                    {{
                    $dashboardData['widgets']['dmsSummary']['draft_documents'] ?? 0
                    }}

                </h2>


            </div>


        </div>


    </div>



</div>


@endif