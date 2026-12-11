<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Stamp Master</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">DMS</li>
                    <li class="breadcrumb-item active">Stamp Master</li>
                </ol>
            </div>
        </div>

        <div class="ms-auto">

            <a href="{{ route('stamps.create') }}" class="btn btn btn-quick-action">

                <i class="bi bi-plus"></i>

                Add Stamp

            </a>

        </div>

    </div>


    <div class="card">

        <div class="card-header">

            <h3 class="card-title">

                Stamp Master

            </h3>

        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="stampTable">

                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Stamp Name</th>
                            <th>Department</th>
                            <th>Stamp Image</th>
                            <th>Status</th>
                            <th>Owner ID</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($stamps as $index => $stamp)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>{{ $stamp->stamp_name }}</td>

                            <td>
                                {{ $stamp->department->department_name ?? '-' }}
                            </td>

                            <td>
                                <img src="{{ $stamp->stamp_image }}" alt="Stamp"
                                    style="width:100px;height:70px;object-fit:contain;">
                            </td>

                            <td>
                                @if($stamp->is_active)
                                <span class="badge bg-success">Active</span>
                                @else
                                <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>{{ $stamp->owner_id ?? '-' }}</td>

                            <td>
                                <a href="{{ route('stamps.edit', $stamp->stamp_id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('stamps.destroy', $stamp->stamp_id) }}" method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this stamp?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                No stamps found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    </div>

</x-app-layout>


@push('scripts')

<script>
    $(function() {

        $('#datatable').DataTable({

            pageLength: 10,

            responsive: true

        });

    });
</script>

@endpush