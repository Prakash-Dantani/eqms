<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Edit Document</h1>

        </div>

    </div>



    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Apply Document Stamp</h4>

            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>

        @include('components.alert')

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Stamp Configuration</h5>
            </div>

            <div class="card-body">

                <form method="POST" id="stampForm" action="{{ route('documents.stamp.preview', $document->id) }}">

                    @csrf

                    <div class="row">

                        {{-- Stamp Selection --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Select Stamp <span class="text-danger">*</span>
                            </label>

                            <select name="stamp_id" id="stamp_id" class="form-select" required>

                                <option value="">Select Stamp</option>

                                @foreach($stamps as $stamp)
                                <option value="{{ $stamp->stamp_id }}" data-image="{{ $stamp->stamp_image }}"
                                    {{ old('stamp_id') == $stamp->stamp_id ? 'selected' : '' }}>

                                    {{ $stamp->stamp_name }}
                                </option>
                                @endforeach

                            </select>

                        </div>

                        {{-- Stamp Preview --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">Selected Stamp Preview</label>

                            <div class="border rounded p-3" style="min-height:120px;">

                                <img id="selectedStampPreview" src="" alt="Stamp Preview"
                                    style="display:none; max-width:180px; max-height:100px; object-fit:contain;">

                                <span id="noStampSelected" class="text-muted">
                                    Select a stamp to preview.
                                </span>

                            </div>

                        </div>

                        {{-- Stamp Position --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Stamp Position <span class="text-danger">*</span>
                            </label>

                            <div class="row">

                                @php
                                $positions = [
                                'top-left' => 'Top Left',
                                'top-center' => 'Top Center',
                                'top-right' => 'Top Right',
                                'bottom-left' => 'Bottom Left',
                                'bottom-center' => 'Bottom Center',
                                'bottom-right' => 'Bottom Right',
                                ];
                                @endphp

                                @foreach($positions as $value => $label)
                                <div class="col-md-4 mb-2">

                                    <div class="form-check border rounded p-3 ps-5">

                                        <input class="form-check-input" type="radio" name="position" id="{{ $value }}"
                                            value="{{ $value }}"
                                            {{ old('position', 'top-right') == $value ? 'checked' : '' }} required>

                                        <label class="form-check-label" for="{{ $value }}">
                                            {{ $label }}
                                        </label>

                                    </div>

                                </div>
                                @endforeach

                            </div>

                        </div>

                        <hr>

                        {{-- Page Selection --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Apply Stamp On Pages
                            </label>

                            <div class="d-flex flex-wrap gap-4">

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="page_mode" id="page_all"
                                        value="all" {{ old('page_mode', 'all') == 'all' ? 'checked' : '' }}>

                                    <label class="form-check-label" for="page_all">
                                        All Pages
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="page_mode" id="page_range"
                                        value="range" {{ old('page_mode') == 'range' ? 'checked' : '' }}>

                                    <label class="form-check-label" for="page_range">
                                        Page Range
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="page_mode" id="page_specific"
                                        value="specific" {{ old('page_mode') == 'specific' ? 'checked' : '' }}>

                                    <label class="form-check-label" for="page_specific">
                                        Specific Pages
                                    </label>
                                </div>

                            </div>

                        </div>

                        {{-- Page Range --}}
                        <div class="col-md-6 mb-3" id="pageRangeSection" style="display:none;">

                            <label class="form-label">From Page</label>

                            <input type="number" name="page_from" class="form-control" min="1"
                                value="{{ old('page_from', 1) }}">

                            <label class="form-label mt-2">To Page</label>

                            <input type="number" name="page_to" class="form-control" min="1"
                                value="{{ old('page_to') }}">

                        </div>

                        {{-- Specific Pages --}}
                        <div class="col-md-6 mb-3" id="specificPageSection" style="display:none;">

                            <label class="form-label">
                                Specific Page Numbers
                            </label>

                            <input type="text" name="specific_pages" class="form-control" placeholder="Example: 1, 3, 5"
                                value="{{ old('specific_pages') }}">

                            <small class="text-muted">
                                Enter comma-separated page numbers.
                            </small>

                        </div>

                    </div>

                    <hr>

                    <div class="d-flex gap-2">

                        {{-- Preview PDF --}}
                        <button type="submit" class="btn btn-info text-white"
                            formaction="{{ route('documents.stamp.preview', $document->id) }}" formtarget="_blank">

                            <i class="bi bi-eye"></i>
                            Preview Stamped PDF

                        </button>

                        {{-- Apply Stamp --}}
                        <button type="submit" class="btn btn-success"
                            formaction="{{ route('documents.stamp.store', $document->id) }}" formtarget="_self"
                            onclick="return confirm('Are you sure you want to apply this stamp to the document?')">

                            <i class="bi bi-stamp"></i>
                            Apply Stamp

                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const stampSelect = document.getElementById('stamp_id');
            const stampPreview = document.getElementById('selectedStampPreview');
            const noStampSelected = document.getElementById('noStampSelected');

            const pageRangeSection = document.getElementById('pageRangeSection');
            const specificPageSection = document.getElementById('specificPageSection');

            function updateStampPreview() {

                const selectedOption = stampSelect.options[stampSelect.selectedIndex];
                const image = selectedOption ? selectedOption.dataset.image : '';

                if (image) {
                    stampPreview.src = image;
                    stampPreview.style.display = 'block';
                    noStampSelected.style.display = 'none';
                } else {
                    stampPreview.src = '';
                    stampPreview.style.display = 'none';
                    noStampSelected.style.display = 'block';
                }
            }

            function updatePageSelection() {

                const mode = document.querySelector(
                    'input[name="page_mode"]:checked'
                )?.value;

                pageRangeSection.style.display =
                    mode === 'range' ? 'block' : 'none';

                specificPageSection.style.display =
                    mode === 'specific' ? 'block' : 'none';
            }

            stampSelect.addEventListener('change', updateStampPreview);

            document.querySelectorAll('input[name="page_mode"]').forEach(function(radio) {
                radio.addEventListener('change', updatePageSelection);
            });

            updateStampPreview();
            updatePageSelection();

        });
    </script>

</x-app-layout>