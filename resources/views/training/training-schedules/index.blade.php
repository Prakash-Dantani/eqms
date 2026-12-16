<x-app-layout>

    <div class="page-header">
        <div>
            <h1 class="page-title">Training Schedule</h1>
            <p class="page-subtitle">DMS / Training Schedule</p>
        </div>

        @if(\App\Helpers\PermissionHelper::can('training-schedule.create'))
        <a href="{{ route('training-schedules.create') }}" class="btn-custom btn-custom-primary">
            <i class="bi bi-plus-circle"></i>
            <span>Schedule Training</span>
        </a>
        @endif
    </div>

    <div class="card mt-3">


        <div class="card-body">


            <form method="GET" class="mb-2" action="{{ route('training-schedules.index') }}">


                <div class="row">


                    <div class="col-md-4">


                        <input type="text" name="search" class="form-control" placeholder="Search Schedule..."
                            value="{{ request('search') }}">


                    </div>



                    <div class="col-md-2">


                        <button class="btn btn-primary">

                            <i class="fas fa-search"></i>

                            Search

                        </button>


                        <a href="{{ route('training-schedules.index') }}" class="btn btn-secondary">

                            Reset

                        </a>


                    </div>


                </div>


            </form>




            <table class="table table-bordered table-hover">


                <thead class="table-dark">


                    <tr>


                        <th>#</th>

                        <th>Training</th>

                        <th>Schedule Title</th>

                        <th>Date</th>

                        <th>Time</th>

                        <th>Mode</th>

                        <th>Trainer</th>

                        <th>Status</th>

                        <th width="220">Action</th>


                    </tr>


                </thead>




                <tbody>


                    @forelse($trainingSchedules as $item)


                    <tr>


                        <td>

                            {{

$loop->iteration +

(($trainingSchedules->currentPage()-1)
*
$trainingSchedules->perPage())

}}

                        </td>




                        <td>

                            {{ $item->trainingMaster->training_name ?? '-' }}

                        </td>



                        <td>

                            {{ $item->schedule_title }}

                        </td>




                        <td>

                            {{ 
date(
'd-m-Y',
strtotime($item->training_date)
)
}}

                        </td>




                        <td>

                            {{ $item->start_time }}

                            -

                            {{ $item->end_time }}

                        </td>




                        <td>

                            {{ $item->training_mode }}

                        </td>




                        <td>

                            {{ $item->trainer->name ?? '-' }}

                        </td>




                        <td>


                            @php

                            $statusClass=[

                            'Draft'=>'secondary',

                            'Scheduled'=>'primary',

                            'Upcoming'=>'info',

                            'In Progress'=>'warning',

                            'Completed'=>'success',

                            'Cancelled'=>'danger',

                            'Postponed'=>'dark',

                            'Overdue'=>'danger'

                            ];

                            @endphp



                            <span class="badge bg-{{

$statusClass[$item->status] ?? 'secondary'

}}">


                                {{ $item->status }}


                            </span>



                        </td>




                        <td>


                            <div class="btn-group">


                                @if(\App\Helpers\PermissionHelper::can('training-schedule.edit'))



                                <a href="{{ route('training-schedules.edit',$item->training_schedule_id) }}"
                                    class="btn btn-warning btn-sm">


                                    <i class="fas fa-edit"></i>


                                </a>



                                <form method="POST"
                                    action="{{ route('training-schedules.status',$item->training_schedule_id) }}">


                                    @csrf



                                    <select name="status" class="form-select form-select-sm"
                                        onchange="this.form.submit()">


                                        <option value="">

                                            Status

                                        </option>


                                        <option>
                                            Scheduled
                                        </option>

                                        <option>
                                            Upcoming
                                        </option>


                                        <option>
                                            In Progress
                                        </option>


                                        <option>
                                            Completed
                                        </option>


                                        <option>
                                            Cancelled
                                        </option>


                                        <option>
                                            Postponed
                                        </option>


                                        <option>
                                            Overdue
                                        </option>



                                    </select>



                                </form>


                                @endif





                                @if(\App\Helpers\PermissionHelper::can('training-schedule.delete'))



                                <form method="POST"
                                    action="{{ route('training-schedules.destroy',$item->training_schedule_id) }}"
                                    onsubmit="return confirm('Delete Schedule?')">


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

                        <td colspan="9" class="text-center text-danger">

                            No Schedule Found

                        </td>

                    </tr>


                    @endforelse



                </tbody>


            </table>


            {{ $trainingSchedules->links() }}


        </div>


    </div>


    </div>


</x-app-layout>