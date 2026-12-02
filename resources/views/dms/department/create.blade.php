<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Create Department</h1>
        </div>

    </div>

    <form action="{{ route('department.store') }}" method="POST">

        @csrf

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Department Name <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="department_name"
                            class="form-control @error('department_name') is-invalid @enderror"
                            value="{{ old('department_name') }}" placeholder="Enter Department Name">

                        @error('department_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Department Code <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="department_code"
                            class="form-control @error('department_code') is-invalid @enderror"
                            value="{{ old('department_code') }}" placeholder="Example : SOP">

                        @error('department_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-12 mb-3">

                        <label class="form-label">

                            Description

                        </label>

                        <textarea name="description" rows="4" class="form-control">{{ old('description') }}</textarea>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            Status

                        </label>

                        <select name="status" class="form-select">

                            <option value="1" selected>
                                Active
                            </option>

                            <option value="0">
                                Inactive
                            </option>

                        </select>

                    </div>

                </div>

            </div>

        </div>

        <div class="mt-3 text-end">

            <a href="{{ route('document-category.index') }}" class="btn btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-success">
                Submit
            </button>

        </div>

    </form>

</x-app-layout>