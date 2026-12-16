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

    <div class="card">
        {{-- Search Filter --}}
        <form method="GET" action="{{ route('training-types.index') }}" class="mb-4">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" class="form-control-custom" name="search" value="{{ request('search') }}"
                        placeholder="Search Training Type...">
                </div>

                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn-custom btn-custom-primary">
                        <i class="bi bi-search"></i>
                        <span>Search</span>
                    </button>

                    <a href="{{ route('training-types.index') }}" class="btn-custom btn-custom-light">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table-custom align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Code</th>
                        <th>Training Type</th>
                        <th>Mandatory</th>
                        <th>Active</th>
                        <th>Display Order</th>
                        <th style="width: 160px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trainingTypes as $item)
                    <tr>
                        <td>
                            {{ $loop->iteration + (($trainingTypes->currentPage() - 1) * $trainingTypes->perPage()) }}
                        </td>
                        <td class="table-order-id">
                            {{ $item->training_type_code }}
                        </td>
                        <td class="table-product-name">
                            {{ $item->training_type_name }}
                        </td>
                        <td>
                            @if($item->is_mandatory)
                            <span class="badge-table success">YES</span>
                            @else
                            <span class="badge-table pending">NO</span>
                            @endif
                        </td>
                        <td>
                            @if($item->is_active)
                            <span class="badge-table success">Active</span>
                            @else
                            <span class="badge-table failed">Inactive</span>
                            @endif
                        </td>
                        <td>
                            {{ $item->display_order }}
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                {{-- Edit --}}
                                @if(\App\Helpers\PermissionHelper::can('training-type.edit'))
                                <a href="{{ route('training-types.edit', $item->training_type_id) }}"
                                    class="table-btn-action" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                @endif

                                {{-- Toggle Status --}}
                                @if(\App\Helpers\PermissionHelper::can('training-type.edit'))
                                <form method="POST"
                                    action="{{ route('training-types.status', $item->training_type_id) }}"
                                    class="d-inline">
                                    @csrf
                                    <button type="submit" class="table-btn-action" title="Change Status">
                                        <i class="bi bi-power"></i>
                                    </button>
                                </form>
                                @endif

                                {{-- Delete --}}
                                @if(\App\Helpers\PermissionHelper::can('training-type.delete'))
                                <form method="POST"
                                    action="{{ route('training-types.destroy', $item->training_type_id) }}"
                                    class="d-inline" onsubmit="return confirm('Delete this Training Type?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="table-btn-action delete" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-danger py-4">
                            No Training Types Found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($trainingTypes->hasPages())
        <div class="table-footer-control mt-3">
            <div class="w-100">
                {{ $trainingTypes->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
        @endif
    </div>

</x-app-layout>