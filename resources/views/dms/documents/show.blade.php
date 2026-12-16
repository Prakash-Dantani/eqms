<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Review Document</h1>

        </div>

    </div>


    <div class="container-fluid">

        {{-- Header --}}

        <div class="card shadow-sm mb-3">

            <div class="card-header bg-primary text-white">

                <h5 class="mb-0">

                    {{ ucwords($document->title) }}

                </h5>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-3">
                        <strong>Document No</strong><br>
                        {{ $document->document_no }}
                    </div>

                    <div class="col-md-3">
                        <strong>Department</strong><br>
                        {{ $document->department->department_name ?? '-' }}
                    </div>

                    <div class="col-md-3">
                        <strong>Category</strong><br>
                        {{ $document->category->category_name ?? '-' }}
                    </div>

                    <div class="col-md-3">
                        <strong>Status</strong><br>
                        {{ $document->status }}
                    </div>

                </div>

            </div>

        </div>

        {{-- Version History --}}

        <div class="card shadow-sm mb-3">

            <div class="card-header">

                <strong>

                    Version History

                </strong>

            </div>

            <div class="card-body p-0">

                <table class="table table-bordered table-hover mb-0">

                    <thead>

                        <tr>

                            <th>Version</th>

                            <th>Status</th>

                            <th>Edited By</th>

                            <th>Date</th>

                            <th width="120">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($document->versions as $version)

                        <tr>

                            <td>

                                {{ $version->version_no }}

                            </td>

                            <td>

                                {{ $version->status }}

                            </td>

                            <td>

                                {{ $version->creator->name ?? '-' }}

                            </td>

                            <td>

                                {{ $version->created_at->format('d-M-Y h:i A') }}

                            </td>

                            <td>

                                <a href="{{ route('documents.view-version',$version->id) }}"
                                    class="btn btn-sm btn-primary">

                                    View

                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="5" class="text-center">

                                No Version Found

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <div class="card mb-3">

            <div class="card-body">

                <x-workflow-actions :document="$document" />

                <x-workflow-submit-modal :document="$document" />
            </div>

        </div>

        {{-- Audit Trail --}}

        <div class="card shadow-sm">

            <div class="card-header">

                <strong>

                    Audit Trail

                </strong>

            </div>

            <div class="card-body p-0">

                <table class="table table-bordered table-striped mb-0">

                    <thead>

                        <tr>

                            <th>Date</th>

                            <th>User</th>

                            <th>Action</th>

                            <th>Description</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($document->auditLogs->sortByDesc('created_at') as $log)

                        <tr>

                            <td>

                                {{ $log->created_at->format('d-M-Y h:i A') }}

                            </td>

                            <td>

                                {{ $log->user->name ?? '-' }}

                            </td>

                            <td>

                                {{ $log->action }}

                            </td>

                            <td>

                                {{ $log->description }}

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="4" class="text-center">

                                No Audit History Available

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


</x-app-layout>