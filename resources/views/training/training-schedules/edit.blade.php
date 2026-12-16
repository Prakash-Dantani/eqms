<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Training Schedule</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Training</li>
                    <li class="breadcrumb-item active">Edit Training Schedule</li>
                </ol>
            </div>
        </div>
    </div>




    <div class="container-fluid">


        <div class="card">


            <div class="card-header">


                <h4>

                    <i class="fas fa-edit"></i>

                    Edit Training Schedule

                </h4>


            </div>



            <form method="POST"
                action="{{ route('training-schedules.update',$trainingSchedule->training_schedule_id) }}">


                @csrf

                @method('PUT')



                <div class="card-body">


                    @include(
                    'training.training-schedules.form'
                    )


                </div>



                <div class="card-footer">


                    <button class="btn btn-success">

                        Update

                    </button>



                    <a href="{{ route('training-schedules.index') }}" class="btn btn-secondary">

                        Back

                    </a>


                </div>


            </form>


        </div>


    </div>




</x-app-layout>