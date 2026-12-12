<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Role</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">DMS</li>
                    <li class="breadcrumb-item active">Role</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="container-fluid">


        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h5 class="mb-0">
                    Role Management
                </h5>


                <a href="{{ route('roles.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i>
                    Add Role
                </a>



            </div>



            <div class="card-body">


                {{-- Search --}}

                <form method="GET" action="{{ route('roles.index') }}" class="mb-3">


                    <div class="row">


                        <div class="col-md-4">

                            <input type="text" name="search" class="form-control" placeholder="Search role..."
                                value="{{ request('search') }}">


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

                            <th width="80">
                                #
                            </th>


                            <th>
                                Role Name
                            </th>


                            <th>
                                Description
                            </th>


                            <th>
                                Status
                            </th>


                            <th width="250">
                                Action
                            </th>


                        </tr>


                    </thead>




                    <tbody>


                        @forelse($roles as $role)


                        <tr>


                            <td>

                                {{ $loop->iteration }}

                            </td>



                            <td>

                                {{ $role->role_name }}

                            </td>



                            <td>

                                {{ $role->description ?? '-' }}

                            </td>




                            <td>


                                @if($role->is_active)

                                <span class="badge bg-success">
                                    Active
                                </span>

                                @else

                                <span class="badge bg-danger">
                                    Inactive
                                </span>

                                @endif


                            </td>




                            <td>


                                <a href="{{ route('roles.edit',$role->role_id) }}" class="btn btn-sm btn-warning">

                                    Edit

                                </a>




                                <a href="{{ route('roles.permissions',$role->role_id) }}"
                                    class="btn btn-sm btn-info text-white">
                                    Permissions
                                </a>




                                <form action="{{ route('roles.destroy',$role->role_id) }}" method="POST"
                                    class="d-inline">


                                    @csrf

                                    @method('DELETE')


                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this role?')">

                                        Delete

                                    </button>


                                </form>



                            </td>


                        </tr>



                        @empty


                        <tr>

                            <td colspan="5" class="text-center">

                                No roles found.

                            </td>

                        </tr>


                        @endforelse



                    </tbody>


                </table>




                <div class="mt-3">

                    {{ $roles->links() }}

                </div>



            </div>


        </div>


    </div>

</x-app-layout>