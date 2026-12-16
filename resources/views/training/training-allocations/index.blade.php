<x-app-layout>

    <div class="page-header">
        <div>
            <h1 class="page-title">Training Allocation</h1>
            <p class="page-subtitle">DMS / Training Allocation</p>
        </div>

        @if(\App\Helpers\PermissionHelper::can('training-allocation.create'))

        <a href="{{ route('training-allocations.create') }}" class="btn btn-primary">

            <i class="fas fa-user-plus"></i>

            Allocate Employee

        </a>

        @endif
    </div>

    <div class="container-fluid">

        <div class="card mt-3">


            <div class="card-body">


                <form method="GET" action="{{ route('training-allocations.index') }}">


                    <div class="row">


                        <div class="col-md-4">


                            <input type="text" name="search" class="form-control" placeholder="Search Employee..."
                                value="{{ request('search') }}">


                        </div>


                        <div class="col-md-2">


                            <button class="btn btn-primary">

                                Search

                            </button>


                            <a href="{{ route('training-allocations.index') }}" class="btn btn-secondary">

                                Reset

                            </a>


                        </div>


                    </div>


                </form>


            </div>


        </div>







        <div class="card mt-3">


            <div class="card-body table-responsive">


                <table class="table table-bordered table-hover">


                    <thead class="table-dark">


                        <tr>


                            <th>#</th>

                            <th>Training</th>

                            <th>Employee</th>

                            <th>Allocation Date</th>

                            <th>Status</th>

                            <th>Attendance</th>

                            <th>Result</th>

                            <th width="200">Action</th>


                        </tr>


                    </thead>



                    <tbody>


                        @forelse($allocations as $item)


                        <tr>


                            <td>

                                {{

$loop->iteration +

(($allocations->currentPage()-1)
*
$allocations->perPage())

}}

                            </td>



                            <td>

                                {{ 
$item->schedule
->trainingMaster
->training_name ?? '-'
}}

                                <br>

                                <small>

                                    {{ 
$item->schedule->training_date ?? ''
}}

                                </small>


                            </td>




                            <td>

                                {{ $item->employee->name ?? '-' }}

                            </td>




                            <td>

                                {{ 
date(
'd-m-Y',
strtotime($item->allocation_date)
)
}}

                            </td>




                            <td>


                                @php

                                $statusColor=[

                                'Pending'=>'secondary',

                                'Assigned'=>'primary',

                                'In Progress'=>'warning',

                                'Completed'=>'success',

                                'Failed'=>'danger',

                                'Expired'=>'dark'

                                ];

                                @endphp



                                <span class="badge bg-{{
$statusColor[$item->status] ?? 'secondary'
}}">


                                    {{ $item->status }}


                                </span>


                            </td>




                            <td>


                                @if(
                                $item->attendance_status=='Present'
                                )


                                <span class="badge bg-success">

                                    Present

                                </span>


                                @elseif(
                                $item->attendance_status=='Absent'
                                )


                                <span class="badge bg-danger">

                                    Absent

                                </span>


                                @else


                                <span class="badge bg-secondary">

                                    Pending

                                </span>


                                @endif


                            </td>




                            <td>

                                {{ $item->result }}

                            </td>





                            <td>


                                <a href="{{ route('training-allocations.show',$item->training_allocation_id) }}"
                                    class="btn btn-info btn-sm">


                                    <i class="fas fa-eye"></i>


                                </a>





                                @if(\App\Helpers\PermissionHelper::can('training-allocation.delete'))


                                <form method="POST"
                                    action="{{ route('training-allocations.destroy',$item->training_allocation_id) }}"
                                    style="display:inline" onsubmit="return confirm('Delete Allocation?')">


                                    @csrf

                                    @method('DELETE')


                                    <button class="btn btn-danger btn-sm">


                                        <i class="fas fa-trash"></i>


                                    </button>


                                </form>


                                @endif



                            </td>


                        </tr>


                        @empty


                        <tr>

                            <td colspan="8" class="text-center text-danger">


                                No Allocation Found


                            </td>


                        </tr>


                        @endforelse


                    </tbody>


                </table>



                {{ $allocations->links() }}


            </div>


        </div>


    </div>

</x-app-layout>