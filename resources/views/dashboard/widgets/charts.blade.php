<div class="row">


    @if(
    in_array(
    'training_summary',
    $dashboardData['widgets']['availableWidgets'] ?? []
    )
    )


    <div class="col-md-6 mb-4">


        <div class="card">


            <div class="card-header">

                Training Status

            </div>


            <div class="card-body">


                <canvas id="trainingChart"></canvas>


            </div>


        </div>


    </div>


    @endif





    @if(
    in_array(
    'document_summary',
    $dashboardData['widgets']['availableWidgets'] ?? []
    )
    )


    <div class="col-md-6 mb-4">


        <div class="card">


            <div class="card-header">

                Document Status

            </div>


            <div class="card-body">


                <canvas id="documentChart"></canvas>


            </div>


        </div>


    </div>


    @endif



</div>





<script src="{{ asset('assets/js/chart.umd.min.js') }}"></script>




<script>
@if(
    in_array(
        'training_summary',
        $dashboardData['widgets']['availableWidgets'] ?? []
    )
)


new Chart(
    document.getElementById('trainingChart'), {


        type: 'doughnut',


        data: {


            labels: @json(
                $dashboardData['widgets']['trainingChart']['labels']
            ),


            datasets: [{

                data: @json(
                    $dashboardData['widgets']['trainingChart']['data']
                )

            }]


        }



    }
);


@endif






@if(
    in_array(
        'document_summary',
        $dashboardData['widgets']['availableWidgets'] ?? []
    )
)


new Chart(
    document.getElementById('documentChart'), {


        type: 'bar',


        data: {


            labels: @json(
                $dashboardData['widgets']['documentChart']['labels']
            ),


            datasets: [{

                label: 'Documents',

                data: @json(
                    $dashboardData['widgets']['documentChart']['data']
                )

            }]


        }



    }
);


@endif
</script>