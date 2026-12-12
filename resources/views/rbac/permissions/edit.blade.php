<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Permission</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">DMS</li>
                    <li class="breadcrumb-item active">Edit Permission</li>
                </ol>
            </div>
        </div>
    </div>




    <div class="container-fluid">


        <div class="card">


            <div class="card-header">

                <h5>
                    Edit Permission
                </h5>

            </div>



            <div class="card-body">


                <form method="POST" action="{{ route('permissions.update',$permission->permission_id) }}">


                    @csrf

                    @method('PUT')




                    <div class="mb-3">


                        <label>
                            Permission Name
                        </label>


                        <input type="text" name="permission_name" class="form-control"
                            value="{{ $permission->permission_name }}">



                    </div>





                    <div class="mb-3">


                        <label>
                            Module
                        </label>


                        <input type="text" name="module" class="form-control" value="{{ $permission->module }}">



                    </div>





                    <div class="mb-3">


                        <label>
                            Description
                        </label>


                        <textarea name="description" class="form-control">{{ $permission->description }}</textarea>



                    </div>





                    <button class="btn btn-success">

                        Update

                    </button>




                    <a href="{{ route('permissions.index') }}" class="btn btn-secondary">

                        Back

                    </a>



                </form>


            </div>


        </div>


    </div>




</x-app-layout>