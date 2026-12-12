<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Assign Permission</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">DMS</li>
                    <li class="breadcrumb-item active">Assign Permission</li>
                </ol>
            </div>
        </div>
    </div>



    <div class="container-fluid">


        <div class="card">


            <div class="card-header d-flex justify-content-between">


                <h5>
                    Assign Permissions
                </h5>


                <span class="badge bg-primary">

                    {{ $role->role_name }}

                </span>


            </div>



            <div class="card-body">



                <form method="POST" action="{{ route('roles.permissions.assign',$role->role_id) }}">


                    @csrf



                    <div class="row">


                        @php

                        $currentModule = '';

                        @endphp



                        @foreach($permissions as $permission)



                        @if($currentModule != $permission->module)


                        @php

                        $currentModule = $permission->module;

                        @endphp



                        <div class="col-md-12 mt-3">


                            <h6 class="text-primary border-bottom pb-2">

                                {{ strtoupper($currentModule) }}

                            </h6>


                        </div>



                        @endif




                        <div class="col-md-4 mb-3">


                            <div class="form-check">


                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                    value="{{ $permission->permission_id }}"
                                    id="permission_{{ $permission->permission_id }}" @if( in_array(
                                    $permission->permission_id,
                                $assignedPermissions
                                )
                                )

                                checked

                                @endif

                                >


                                <label class="form-check-label" for="permission_{{ $permission->permission_id }}">


                                    {{ $permission->permission_name }}



                                    <br>


                                    <small class="text-muted">

                                        {{ $permission->description }}

                                    </small>



                                </label>



                            </div>


                        </div>



                        @endforeach



                    </div>





                    <div class="mt-4">


                        <button class="btn btn-success">

                            Save Permissions

                        </button>




                        <a href="{{ route('roles.index') }}" class="btn btn-secondary">

                            Back

                        </a>



                    </div>




                </form>


            </div>


        </div>


    </div>


</x-app-layout>