<x-app-layout>

    <div class="page-header">
        <div>
            <h1 class="page-title">Training Type Master</h1>
            <p class="page-subtitle">DMS / Master / Training Types</p>
        </div>

        @if(\App\Helpers\PermissionHelper::can('training-type.create'))
        <a href="{{ route('training-types.create') }}" class="btn-custom btn-custom-primary">
            <i class="bi bi-plus-circle"></i>
            <span>Add Training Type</span>
        </a>
        @endif
    </div>

    <div class="container-fluid">


        <div class="card">

            <div class="card-header d-flex justify-content-between">


                <h4 class="mb-0">

                    <i class="fas fa-chalkboard-teacher"></i>

                    Training Master

                </h4>



                @if(\App\Helpers\PermissionHelper::can('training-master.create'))

                <a href="{{ route('training-masters.create') }}" class="btn btn-primary">


                    <i class="fas fa-plus"></i>

                    Add Training


                </a>

                @endif


            </div>

            <div class="card-body">


                <form method="GET" action="{{ route('training-masters.index') }}">


                    <div class="row">


                        <div class="col-md-4">

                            <input type="text" name="search" class="form-control" placeholder="Search Training..."
                                value="{{ request('search') }}">


                        </div>


                        <div class="col-md-2">


                            <button class="btn btn-primary">

                                <i class="fas fa-search"></i>

                                Search

                            </button>


                            <a href="{{ route('training-masters.index') }}" class="btn btn-secondary">

                                Reset

                            </a>


                        </div>


                    </div>


                </form>




                <table class="table table-bordered table-hover">


                    <thead class="table-dark">


                        <tr>

                            <th>#</th>

                            <th>Code</th>

                            <th>Training Name</th>

                            <th>Type</th>

                            <th>Department</th>

                            <th>Trainer</th>

                            <th>Status</th>

                            <th width="180">Action</th>


                        </tr>


                    </thead>



                    <tbody>


                        @forelse($trainingMasters as $item)


                        <tr>


                            <td>

                                {{ 
$loop->iteration +
(($trainingMasters->currentPage()-1)
*
$trainingMasters->perPage())
}}

                            </td>



                            <td>

                                {{ $item->training_code }}

                            </td>



                            <td>

                                {{ $item->training_name }}

                            </td>



                            <td>

                                {{ $item->trainingType->training_type_name ?? '-' }}

                            </td>



                            <td>

                                {{ $item->department->department_name ?? '-' }}

                            </td>



                            <td>

                                {{ $item->trainer->name ?? '-' }}

                            </td>




                            <td>


                                @if($item->is_active)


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


                                <div class="btn-group">



                                    @if(\App\Helpers\PermissionHelper::can('training-master.edit'))


                                    <a href="{{ route('training-masters.edit',$item->training_master_id) }}"
                                        class="btn btn-warning btn-sm">

                                        <i class="fas fa-edit"></i>

                                    </a>



                                    <form method="POST"
                                        action="{{ route('training-masters.status',$item->training_master_id) }}">

                                        @csrf


                                        <button class="btn btn-info btn-sm">

                                            <i class="fas fa-power-off"></i>

                                        </button>


                                    </form>


                                    @endif





                                    @if(\App\Helpers\PermissionHelper::can('training-master.delete'))


                                    <form method="POST"
                                        action="{{ route('training-masters.destroy',$item->training_master_id) }}"
                                        onsubmit="return confirm('Delete Training?')">


                                        @csrf

                                        @method('DELETE')


                                        <button class="btn btn-danger btn-sm">


                                            <i class="fas fa-trash"></i>


                                        </button>


                                    </form>


                                    @endif



                                </div>


                            </td>



                        </tr>


                        @empty


                        <tr>


                            <td colspan="8" class="text-center text-danger">


                                No Training Found


                            </td>


                        </tr>


                        @endforelse



                    </tbody>


                </table>



                <!-- <div class="table-footer-control mt-3">
                    <div class="w-100"> -->
                {{ $trainingMasters->withQueryString()->links('pagination::bootstrap-5') }}
                <!-- </div>
                </div> -->

            </div>


        </div>


    </div>


</x-app-layout>