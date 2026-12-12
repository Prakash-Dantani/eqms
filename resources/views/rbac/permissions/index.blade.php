<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Permission</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">DMS</li>
                    <li class="breadcrumb-item active">Permission</li>
                </ol>
            </div>
        </div>
    </div>


    <div class="container-fluid">


        <div class="card">


            <div class="card-header d-flex justify-content-between align-items-center">


                <h5 class="mb-0">
                    Permission Management
                </h5>



                <a href="{{ route('permissions.create') }}" class="btn btn-success">

                    <i class="bi bi-plus-circle"></i>
                    Add Permission

                </a>


            </div>



            <div class="card-body">
                <br><br>

                Permission Test:

                {{
                    \App\Helpers\PermissionHelper::can('role.manage')
                    ? 'YES'
                    : 'NO'
                }}

                <br><br>
                <pre>

                {{ print_r(auth()->user()->roles->toArray()) }}
                </pre>

                <form method="GET" action="{{ route('permissions.index') }}" class="mb-3">


                    <div class="row">


                        <div class="col-md-4">

                            <input type="text" name="search" class="form-control" placeholder="Search permission..."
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


                            <th width="70">
                                #
                            </th>


                            <th>
                                Permission
                            </th>


                            <th>
                                Module
                            </th>


                            <th>
                                Description
                            </th>


                            <th width="180">
                                Action
                            </th>


                        </tr>


                    </thead>



                    <tbody>


                        @forelse($permissions as $permission)


                        <tr>


                            <td>

                                {{ $loop->iteration }}

                            </td>



                            <td>

                                {{ $permission->permission_name }}

                            </td>



                            <td>

                                <span class="badge bg-info text-dark">

                                    {{ strtoupper($permission->module) }}

                                </span>

                            </td>



                            <td>

                                {{ $permission->description ?? '-' }}

                            </td>



                            <td>


                                <a href="{{ route('permissions.edit',$permission->permission_id) }}"
                                    class="btn btn-sm btn-warning">

                                    Edit

                                </a>




                                <form action="{{ route('permissions.destroy',$permission->permission_id) }}"
                                    method="POST" class="d-inline">


                                    @csrf

                                    @method('DELETE')


                                    <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete permission?')">

                                        Delete

                                    </button>



                                </form>



                            </td>



                        </tr>


                        @empty


                        <tr>

                            <td colspan="5" class="text-center">

                                No permission found.

                            </td>

                        </tr>


                        @endforelse



                    </tbody>


                </table>




                <div>

                    {{ $permissions->links() }}

                </div>



            </div>


        </div>


    </div>



</x-app-layout>