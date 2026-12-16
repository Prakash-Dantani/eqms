<div class="row">


    <div class="col-md-4 mb-3">


        <label>

            Training Code *

        </label>


        <input type="text" name="training_code" class="form-control"
            value="{{ old('training_code',$trainingMaster->training_code ?? '') }}">


    </div>




    <div class="col-md-8 mb-3">


        <label>

            Training Name *

        </label>


        <input type="text" name="training_name" class="form-control"
            value="{{ old('training_name',$trainingMaster->training_name ?? '') }}">


    </div>





    <div class="col-md-4 mb-3">


        <label>

            Training Type *

        </label>


        <select name="training_type_id" class="form-control">


            <option value="">

                Select

            </option>


            @foreach($trainingTypes as $type)


            <option value="{{ $type->training_type_id }}" @if( old( 'training_type_id' , $trainingMaster->
                training_type_id ?? ''
                )
                ==
                $type->training_type_id
                )

                selected

                @endif


                >


                {{ $type->training_type_name }}


            </option>


            @endforeach


        </select>


    </div>





    <div class="col-md-4 mb-3">


        <label>

            Department

        </label>


        <select name="department_id" class="form-control">


            <option value="">Select</option>


            @foreach($departments as $dept)


            <option value="{{ $dept->department_id }}" @if( old( 'department_id' , $trainingMaster->department_id ?? ''
                )
                ==
                $dept->department_id
                )

                selected

                @endif

                >


                {{ $dept->department_name }}


            </option>


            @endforeach


        </select>


    </div>





    <div class="col-md-4 mb-3">


        <label>

            Trainer

        </label>


        <select name="trainer_id" class="form-control">


            <option value="">

                Select

            </option>



            @foreach($trainers as $trainer)


            <option value="{{ $trainer->id }}" @if( old( 'trainer_id' , $trainingMaster->trainer_id ?? ''
                )
                ==
                $trainer->id
                )

                selected

                @endif


                >


                {{ $trainer->name }}


            </option>


            @endforeach



        </select>


    </div>





    <div class="col-md-4 mb-3">


        <label>

            Duration Minutes

        </label>


        <input type="number" name="duration_minutes" class="form-control"
            value="{{ old('duration_minutes',$trainingMaster->duration_minutes ?? '') }}">


    </div>





    <div class="col-md-4 mb-3">


        <label>

            Frequency

        </label>


        <input type="text" name="frequency" class="form-control"
            value="{{ old('frequency',$trainingMaster->frequency ?? '') }}">


    </div>





    <div class="col-md-4 mb-3">


        <label>

            Pass Percentage

        </label>


        <input type="number" name="pass_percentage" class="form-control"
            value="{{ old('pass_percentage',$trainingMaster->pass_percentage ?? 0) }}">


    </div>





    <div class="col-md-6 mb-3">


        <label>

            Validity Days

        </label>


        <input type="number" name="validity_days" class="form-control"
            value="{{ old('validity_days',$trainingMaster->validity_days ?? '') }}">


    </div>





    <div class="col-md-6 mb-3">


        <label>

            Retraining Period Days

        </label>


        <input type="number" name="retraining_period_days" class="form-control"
            value="{{ old('retraining_period_days',$trainingMaster->retraining_period_days ?? '') }}">


    </div>





    <div class="col-md-12 mb-3">


        <label>

            Topic

        </label>


        <textarea name="topic" class="form-control" rows="3">{{ old('topic',$trainingMaster->topic ?? '') }}</textarea>


    </div>





    <div class="col-md-12 mb-3">


        <label>

            Description

        </label>


        <textarea name="description" class="form-control"
            rows="3">{{ old('description',$trainingMaster->description ?? '') }}</textarea>


    </div>




    <div class="col-md-4">


        <div class="form-check form-switch">


            <input type="checkbox" name="is_active" value="1" class="form-check-input" @checked( old( 'is_active' ,
                $trainingMaster->is_active ?? true
            )
            )

            >


            <label class="form-check-label">

                Active

            </label>


        </div>


    </div>


</div>