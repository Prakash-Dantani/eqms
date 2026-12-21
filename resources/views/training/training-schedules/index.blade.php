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
    <div class="container-fluid">

        <div class="card mt-3">


            <div class="card-body">

                <form method="GET" action="{{ route('training-schedules.index') }}" class="mb-4">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <input type="text" class="form-control-custom" name="search" value="{{ request('search') }}"
                                placeholder="Search Training ...">
                        </div>

                        <div class="col-auto d-flex gap-2">
                            <button type="submit" class="btn-custom btn-custom-primary">
                                <i class="bi bi-search"></i>
                                <span>Search</span>
                            </button>

                            <a href="{{ route('training-schedules.index') }}" class="btn-custom btn-custom-light">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table-custom align-middle">

                        <thead>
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
                                    {{ date('d-m-Y', strtotime($item->training_date)) }}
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

                                    <span class="badge bg-{{$statusClass[$item->status] ?? 'secondary'}}">
                                        {{ $item->status }}
                                    </span>
                                </td>

                                <td>
                                    <div class="btn-group gap-1">
                                        @if(\App\Helpers\PermissionHelper::can('training-schedule.edit'))

                                        <form method="POST"
                                            action="{{ route('training-schedules.status',$item->training_schedule_id) }}">
                                            @csrf
                                            <select name="status" class="form-select form-select-sm" autocomplete="off"
                                                onchange="this.form.submit()" style="width: auto;">
                                                <option value="">Status</option>

                                                @foreach($statusClass as $key => $val)
                                                <option value="{{ $key }}" @selected(trim($item->status) ===
                                                    trim($key))>
                                                    {{ $key }}
                                                </option>
                                                @endforeach
                                            </select>

                                        </form>

                                        <a href="{{ route('training-schedules.edit',$item->training_schedule_id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="bi bi-edit"></i> Edit
                                        </a>

                                        @endif
                                        @if(\App\Helpers\PermissionHelper::can('training-schedule.delete'))
                                        <form method="POST"
                                            action="{{ route('training-schedules.destroy',$item->training_schedule_id) }}"
                                            onsubmit="return confirm('Delete Schedule?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i> Delete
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
                    @if($trainingSchedules->hasPages())
                    <div class="table-footer-control mt-3">
                        <div class="w-100">
                            {{ $trainingSchedules->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>