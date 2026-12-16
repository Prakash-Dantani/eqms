<x-app-layout>

    <div class="page-header">
        <div>
            <h1 class="page-title">Training Master</h1>
            <p class="page-subtitle">DMS / Master / Edit Training</p>
        </div>

    </div>


    <div class="container-fluid">


        <div class="card">


            <div class="card-header">

                <h4>

                    <i class="fas fa-edit"></i>

                    Edit Training Master

                </h4>

            </div>



            <form method="POST" action="{{ route('training-masters.update',$trainingMaster->training_master_id) }}">


                @csrf

                @method('PUT')


                <div class="card-body">


                    @include(
                    'training.training-masters.form'
                    )


                </div>



                <div class="card-footer">


                    <button class="btn btn-success">

                        Update

                    </button>


                    <a href="{{ route('training-masters.index') }}" class="btn btn-secondary">

                        Back

                    </a>


                </div>


            </form>


        </div>


    </div>


</x-app-layout>