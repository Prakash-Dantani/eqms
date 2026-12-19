<x-app-layout>


    <div class="page-header">

        <div>

            <h1 class="page-title">
                Dashboard
            </h1>

            <p class="page-subtitle">
                EQMS Dashboard
            </p>

        </div>


    </div>




    <div class="container-fluid">


        @include('dashboard.widgets.dms-summary')
        @include('dashboard.widgets.training-summary')
        @include('dashboard.widgets.charts')


    </div>


</x-app-layout>