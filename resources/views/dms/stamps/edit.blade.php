<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Edit Stamp</h1>
        </div>

    </div>

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Edit Stamp</h4>

            <a href="{{ route('stamps.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>

        <div class="card">
            <div class="card-body">

                <form action="{{ route('stamps.update', $stamp->stamp_id) }}" method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        {{-- Stamp ID --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stamp ID</label>

                            <input type="text" class="form-control" value="{{ $stamp->stamp_id }}" readonly>
                        </div>

                        {{-- Stamp Name --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Stamp Name <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="stamp_name"
                                class="form-control @error('stamp_name') is-invalid @enderror"
                                value="{{ old('stamp_name', $stamp->stamp_name) }}">

                            @error('stamp_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Department --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Department <span class="text-danger">*</span>
                            </label>

                            <select name="department_id"
                                class="form-select @error('department_id') is-invalid @enderror">

                                <option value="">Select Department</option>

                                @foreach($departments as $department)
                                <option value="{{ $department->id }}"
                                    {{ old('department_id', $stamp->department_id) == $department->id ? 'selected' : '' }}>
                                    {{ $department->department_name }}
                                </option>
                                @endforeach

                            </select>

                            @error('department_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Current Stamp Image --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Current Stamp Image</label>

                            <div>
                                <img src="{{ $stamp->stamp_image }}" alt="Current Stamp"
                                    style="max-width:200px;max-height:150px;object-fit:contain;">
                            </div>
                        </div>

                        {{-- Replace Image --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Replace Stamp Image</label>

                            <input type="file" name="stamp_image" id="stamp_image"
                                class="form-control @error('stamp_image') is-invalid @enderror"
                                accept="image/png,image/jpeg">

                            <small class="text-muted">
                                Leave empty to keep the existing image.
                            </small>

                            @error('stamp_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="mt-3">
                                <img id="stampPreview" src="" alt="New Stamp Preview"
                                    style="display:none;max-width:200px;max-height:150px;object-fit:contain;">
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Status <span class="text-danger">*</span>
                            </label>

                            <select name="is_active" class="form-select">
                                <option value="1" {{ old('is_active', $stamp->is_active) == '1' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0" {{ old('is_active', $stamp->is_active) == '0' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>
                        </div>

                    </div>

                    <hr>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Stamp
                    </button>

                    <a href="{{ route('stamps.index') }}" class="btn btn-light">
                        Cancel
                    </a>

                </form>

            </div>
        </div>

    </div>

    <script>
    document.getElementById('stamp_image').addEventListener('change', function(event) {

        const file = event.target.files[0];
        const preview = document.getElementById('stampPreview');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.src = '';
            preview.style.display = 'none';
        }

    });
    </script>
</x-app-layout>