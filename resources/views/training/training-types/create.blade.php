<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Training Type</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Training</li>
                    <li class="breadcrumb-item active">Training Type</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="container-fluid">


        <div class="card">


            <div class="card-header">


                <h4>

                    <i class="fas fa-plus-circle"></i>

                    Create Training Type

                </h4>


            </div>



            <form method="POST" action="{{ route('training-types.store') }}">

                @csrf



                <div class="card-body">


                    @include(
                    'training.training-types.form'
                    )


                </div>



                <div class="card-footer">


                    <button class="btn btn-primary">

                        Save

                    </button>



                    <a href="{{ route('training-types.index') }}" class="btn btn-secondary">

                        Back

                    </a>


                </div>



            </form>


        </div>


    </div>

</x-app-layout>