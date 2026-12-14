<div class="card mb-3">

    <div class="card-header">

        <strong>

            {{ $version->document->document_number }}

        </strong>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-4">

                <strong>Document</strong>

                <br>

                {{ $version->document->document_title }}

            </div>

            <div class="col-md-2">

                <strong>Version</strong>

                <br>

                {{ $version->version_number }}

            </div>

            <div class="col-md-2">

                <strong>Status</strong>

                <br>

                {{ $version->status }}

            </div>

            <div class="col-md-2">

                <strong>Created By</strong>

                <br>

                {{ $version->creator->name }}

            </div>

            <div class="col-md-2">

                <strong>Date</strong>

                <br>

                {{ $version->created_at->format('d-M-Y h:i A') }}

            </div>

        </div>

    </div>

</div>

<div class="card">

    <div class="card-header">

        <strong>

            Document Content

        </strong>

    </div>

    <div class="card-body">

        {!! $version->document_content !!}

    </div>

</div>


<div class="card mt-3">

    <div class="card-header">

        <strong>

            Activity Timeline

        </strong>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th>Date</th>

                    <th>User</th>

                    <th>Action</th>

                    <th>Description</th>

                </tr>

            </thead>

            <tbody>

                @forelse($version->auditLogs as $log)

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

                        No Activity Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>