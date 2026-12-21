<x-app-layout>

    <div class="page-header">
        <div>
            <h1 class="page-title">Training Master</h1>
            <p class="page-subtitle">DMS / Master / Trainings</p>
        </div>


        @if(\App\Helpers\PermissionHelper::can('training-master.create'))
        <a href="{{ route('training-masters.create') }}" class="btn-custom btn-custom-primary">
            <i class="bi bi-plus-circle"></i>
            Add Training
        </a>
        @endif
    </div>

    <div class="container-fluid">


        <div class="card">

            <div class="card-body">
                <form method="GET" action="{{ route('training-masters.index') }}" class="mb-4">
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

                            <a href="{{ route('training-masters.index') }}" class="btn-custom btn-custom-light">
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
                                    <div class="btn-group gap-1">
                                        @if(\App\Helpers\PermissionHelper::can('training-master.edit'))

                                        <!-- <form method="POST"
                                            action="{{ route('training-masters.status', $item->training_master_id) }}"
                                            class="d-inline">
                                            @csrf
                                            <div class="form-switch-custom mb-0 justify-content-center"
                                                title="{{ $item->is_active ? 'Active — click to deactivate' : 'Inactive — click to activate' }}">
                                                <input type="checkbox"
                                                    class="form-switch-input-custom  {{ $item->is_active ? 'bg-success' : 'bg-danger' }}"
                                                    {{ $item->is_active ? 'checked' : '' }}
                                                    onchange="if(confirm('Are you sure you want to {{ $item->is_active ? 'deactivate' : 'activate' }} this Training Master?')) { this.form.submit(); } else { this.checked = !this.checked; }"
                                                    aria-label="{{ $item->is_active ? 'Active' : 'Inactive' }}">
                                            </div>
                                        </form> -->

                                        <form method="POST"
                                            action="{{ route('training-masters.status', $item->training_master_id) }}"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to {{ $item->is_active ? 'deactivate' : 'activate' }} this Training Master?')">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-sm d-inline-flex align-items-center gap-1 {{ $item->is_active ? 'btn-outline-danger' : 'btn-success' }}"
                                                title="{{ $item->is_active ? 'Deactivate' : 'Activate' }}">
                                                <!-- <i class="bi {{ $item->is_active ? 'bi-x-circle' : 'bi-check-circle' }}"></i> -->
                                                <span>{{ $item->is_active ? 'Deactivate' : 'Activate' }}</span>
                                            </button>
                                        </form>
                                        @endif

                                        <a href="{{ route('training-masters.edit',$item->training_master_id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        @if(\App\Helpers\PermissionHelper::can('training-master.delete'))
                                        <form method="POST"
                                            action="{{ route('training-masters.destroy',$item->training_master_id) }}"
                                            onsubmit="return confirm('Delete Training?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Delete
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
                </div>

                @if($trainingMasters->hasPages())
                <div class="table-footer-control mt-3">
                    <div class="w-100">
                        {{ $trainingMasters->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>
                @endif

            </div>


        </div>
    </div>


</x-app-layout>