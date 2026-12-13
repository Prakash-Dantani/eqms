<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">User Roles</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">DMS</li>
                    <li class="breadcrumb-item active">User Roles</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="container-fluid">


        <div class="card">


            <div class="card-header d-flex justify-content-between align-items-center">

                <h5 class="mb-0">
                    User Role Management
                </h5>


            </div>



            <div class="card-body">


                <form method="GET" action="{{ route('user-roles.index') }}" class="mb-3">


                    <div class="row">


                        <div class="col-md-4">


                            <input type="text" name="search" class="form-control"
                                placeholder="Search user name/email..." value="{{ request('search') }}">


                        </div>



                        <div class="col-md-2">


                            <button class="btn btn-primary">

                                Search

                            </button>


                        </div>


                    </div>


                </form>





                <table class="table table-bordered table-striped">


                    <thead class="table-dark">


                        <tr>

                            <th width="60">
                                #
                            </th>


                            <th>
                                User
                            </th>


                            <th>
                                Email
                            </th>


                            <th>
                                Assigned Roles
                            </th>


                            <th width="220">
                                Action
                            </th>


                        </tr>


                    </thead>



                    <tbody>


                        @forelse($users as $user)


                        <tr>


                            <td>

                                {{ $loop->iteration }}

                            </td>



                            <td>

                                {{ $user->name }}

                            </td>



                            <td>

                                {{ $user->email }}

                            </td>



                            <td>


                                @forelse($user->roles as $role)


                                <span class="badge bg-primary me-1">

                                    {{ $role->role_name }}

                                </span>


                                @empty


                                <span class="text-muted">

                                    No Role Assigned

                                </span>


                                @endforelse



                            </td>



                            <td>



                                <a href="{{ route('user-roles.assign',$user->id) }}" class="btn btn-sm btn-success">


                                    Assign Role


                                </a>




                                <a href="{{ route('user-roles.permissions',$user->id) }}"
                                    class="btn btn-sm btn-info text-white">


                                    Permissions


                                </a>



                            </td>



                        </tr>


                        @empty


                        <tr>

                            <td colspan="5" class="text-center">

                                No users found.

                            </td>

                        </tr>


                        @endforelse



                    </tbody>


                </table>




                <div>

                    {{ $users->links() }}

                </div>


            </div>


        </div>


    </div>

</x-app-layout>