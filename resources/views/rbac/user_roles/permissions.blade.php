<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Role</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">DMS</li>
                    <li class="breadcrumb-item active">Edit Role</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="container-fluid">


        <div class="card">


            <div class="card-header">


                <h5>

                    User Permissions

                </h5>


            </div>



            <div class="card-body">



                <div class="mb-3">


                    <strong>User:</strong>

                    {{ $user->name }}


                    <br>


                    <strong>Email:</strong>

                    {{ $user->email }}


                </div>





                <table class="table table-bordered">


                    <thead class="table-dark">


                        <tr>

                            <th>
                                Permission
                            </th>


                            <th>
                                Module
                            </th>


                            <th>
                                Description
                            </th>


                        </tr>


                    </thead>



                    <tbody>


                        @forelse($permissions as $permission)


                        <tr>


                            <td>

                                {{ $permission->permission_name }}

                            </td>



                            <td>


                                <span class="badge bg-info text-dark">

                                    {{ strtoupper($permission->module) }}

                                </span>


                            </td>



                            <td>

                                {{ $permission->description }}

                            </td>


                        </tr>


                        @empty


                        <tr>

                            <td colspan="3" class="text-center">

                                No permissions found.

                            </td>


                        </tr>


                        @endforelse



                    </tbody>


                </table>



                <a href="{{ route('user-roles.index') }}" class="btn btn-secondary">

                    Back

                </a>



            </div>


        </div>


    </div>


</x-app-layout>