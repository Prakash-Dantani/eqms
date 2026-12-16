<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Training Type</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Training</li>
                    <li class="breadcrumb-item active">Edit Training Type</li>
                </ol>
            </div>
        </div>
    </div>


    <div class="container-fluid">


        <div class="card">


            <div class="card-header">


                <h4>

                    <i class="fas fa-edit"></i>

                    Edit Training Type

                </h4>


            </div>




            <form method="POST" action="{{ route('training-types.update',$trainingType->training_type_id) }}">

                @csrf

                @method('PUT')



                <div class="card-body">


                    @include(
                    'training.training-types.form'
                    )


                </div>




                <div class="card-footer">


                    <button class="btn btn-success">

                        Update

                    </button>



                    <a href="{{ route('training-types.index') }}" class="btn btn-secondary">

                        Back

                    </a>


                </div>


            </form>


        </div>


    </div>


</x-app-layout>