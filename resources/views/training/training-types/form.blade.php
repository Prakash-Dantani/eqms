<div class="row">


    {{-- Training Type Name --}}
    <div class="col-md-6 mb-3">

        <label class="form-label">

            Training Type Name
            <span class="text-danger">*</span>

        </label>


        <input type="text" name="training_type_name"
            class="form-control @error('training_type_name') is-invalid @enderror"
            value="{{ old('training_type_name',$trainingType->training_type_name ?? '') }}" required>


        @error('training_type_name')

        <div class="invalid-feedback">

            {{ $message }}

        </div>

        @enderror

    </div>



    {{-- Training Type Code --}}
    <div class="col-md-6 mb-3">

        <label class="form-label">

            Training Type Code
            <span class="text-danger">*</span>

        </label>


        <input type="text" name="training_type_code"
            class="form-control @error('training_type_code') is-invalid @enderror"
            value="{{ old('training_type_code',$trainingType->training_type_code ?? '') }}" required>


        @error('training_type_code')

        <div class="invalid-feedback">

            {{ $message }}

        </div>

        @enderror


    </div>




    {{-- Description --}}
    <div class="col-md-12 mb-3">


        <label class="form-label">

            Description

        </label>


        <textarea name="description" class="form-control"
            rows="3">{{ old('description',$trainingType->description ?? '') }}</textarea>


    </div>




    {{-- Display Order --}}
    <div class="col-md-4 mb-3">


        <label class="form-label">

            Display Order

        </label>


        <input type="number" name="display_order" class="form-control" min="1"
            value="{{ old('display_order',$trainingType->display_order ?? 1) }}">


    </div>




    {{-- Mandatory --}}
    <div class="col-md-4 mb-3">


        <label class="form-label d-block">

            Mandatory Training

        </label>


        <div class="form-check form-switch">


            <input class="form-check-input" type="checkbox" name="is_mandatory" value="1" @checked( old( 'is_mandatory'
                , $trainingType->is_mandatory ?? false
            )
            )
            >


            <label class="form-check-label">

                Required

            </label>


        </div>


    </div>




    {{-- Active --}}
    <div class="col-md-4 mb-3">


        <label class="form-label d-block">

            Status

        </label>


        <div class="form-check form-switch">


            <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked( old( 'is_active' ,
                $trainingType->is_active ?? true
            )
            )
            >


            <label class="form-check-label">

                Active

            </label>


        </div>


    </div>


</div>