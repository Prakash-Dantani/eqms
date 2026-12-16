<div class="row">



    <div class="col-md-6 mb-3">

        <label>

            Training Master *

        </label>


        <select name="training_master_id" class="form-control">


            <option value="">

                Select Training

            </option>


            @foreach($trainingMasters as $training)


            <option value="{{ $training->training_master_id }}" @if( old( 'training_master_id' , $trainingSchedule->
                training_master_id ?? ''
                )
                ==
                $training->training_master_id
                )

                selected

                @endif

                >


                {{ $training->training_name }}


            </option>


            @endforeach


        </select>


    </div>





    <div class="col-md-6 mb-3">


        <label>

            Schedule Title *

        </label>


        <input type="text" name="schedule_title" class="form-control"
            value="{{ old('schedule_title',$trainingSchedule->schedule_title ?? '') }}">


    </div>






    <div class="col-md-4 mb-3">


        <label>

            Training Date *

        </label>


        <input type="date" name="training_date" class="form-control"
            value="{{ old('training_date',$trainingSchedule->training_date ?? '') }}">


    </div>





    <div class="col-md-4 mb-3">


        <label>

            Start Time

        </label>


        <input type="time" name="start_time" class="form-control"
            value="{{ old('start_time',$trainingSchedule->start_time ?? '') }}">


    </div>





    <div class="col-md-4 mb-3">


        <label>

            End Time

        </label>


        <input type="time" name="end_time" class="form-control"
            value="{{ old('end_time',$trainingSchedule->end_time ?? '') }}">


    </div>





    <div class="col-md-4 mb-3">


        <label>

            Training Mode *

        </label>



        <select name="training_mode" class="form-control">


            <option>Classroom</option>

            <option>Online</option>

            <option>On Job</option>

            <option>External</option>


        </select>


    </div>






    <div class="col-md-4 mb-3">


        <label>

            Trainer

        </label>


        <select name="trainer_id" class="form-control">


            <option value="">

                Select Trainer

            </option>



            @foreach($trainers as $trainer)


            <option value="{{ $trainer->id }}">


                {{ $trainer->name }}


            </option>


            @endforeach


        </select>


    </div>





    <div class="col-md-4 mb-3">


        <label>

            Maximum Participants

        </label>


        <input type="number" name="max_participants" class="form-control"
            value="{{ old('max_participants',$trainingSchedule->max_participants ?? '') }}">


    </div>






    <div class="col-md-12 mb-3">


        <label>

            Remarks

        </label>


        <textarea name="remarks" class="form-control"
            rows="3">{{ old('remarks',$trainingSchedule->remarks ?? '') }}</textarea>


    </div>



</div>