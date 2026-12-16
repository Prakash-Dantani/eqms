<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Schedule Training</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Training</li>
                    <li class="breadcrumb-item active">Schedule Training</li>
                </ol>
            </div>
        </div>
    </div>


    <div class="container-fluid">


        <div class="card">


            <div class="card-header">


                <h4>

                    <i class="fas fa-calendar-plus"></i>

                    Create Training Schedule

                </h4>


            </div>



            <form method="POST" action="{{ route('training-schedules.store') }}">


                @csrf


                <div class="card-body">


                    @include(
                    'training.training-schedules.form'
                    )


                </div>



                <div class="card-footer">


                    <button class="btn btn-primary">

                        Save

                    </button>


                    <a href="{{ route('training-schedules.index') }}" class="btn btn-secondary">

                        Back

                    </a>


                </div>


            </form>


        </div>


    </div>


</x-app-layout>