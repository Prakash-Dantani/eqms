<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Edit Document</h1>

        </div>

    </div>

    <form action="{{ route('update-document') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="row g-4">
            <input type="hidden" name="id" id="id" value="{{ $document->id }}">
            <select name="revision_type" class="form-select">

                <option value="minor">Minor Revision</option>

                <option value="major">Major Revision</option>

            </select>
            <div class="col-lg-12">
                <textarea class="form-control ckeditor" id="ckeditor-textarea"
                    name="description">{{ old('description', $document->currentVersion->html_content ?? '') }}</textarea>

            </div>

        </div>



        <div class="mt-4 d-flex justify-content-end gap-2">

            <a href="{{ route('documents.index') }}" class="btn btn-secondary">

                Cancel

            </a>


            <button type="submit" class="btn btn-warning">

                <i class="bi bi-check-circle"></i>

                Update Document

            </button>

        </div>

    </form>

    <div class="mt-4 d-flex justify-content-end gap-2">

        <form action="{{ route('documents.approve',$document->id) }}" method="POST">

            @csrf

            <button class="btn btn-success">

                Approve

            </button>

        </form>

        <form action="{{ route('documents.reject',$document->id) }}" method="POST">

            @csrf

            <button class="btn btn-danger">

                Reject

            </button>

        </form>


        @if($document->status == 'Draft')

        <form method="POST" action="{{ route('documents.submit',$document->id) }}">

            @csrf

            <button class="btn btn-primary">

                Submit For Review

            </button>

        </form>

        @endif

        <a href="{{ route('documents.stamp.create', $document->id) }}" class="btn btn-primary">

            <i class="bi bi-stamp"></i>
            Apply Stamp

        </a>

        {{-- <a href="{{ route('documents.stamp.pdf', [
                    'document' => $document->id,
                    'application' => $application->id
                    ]) }}" target="_blank" class="btn btn-success">

        <i class="bi bi-file-pdf"></i>
        View Stamped PDF

        </a> --}}
    </div>

</x-app-layout>
@include('components.ckeditor')