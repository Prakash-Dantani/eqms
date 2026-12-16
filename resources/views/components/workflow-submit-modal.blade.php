<div class="modal fade" id="submitModal">


    <div class="modal-dialog">


        <div class="modal-content">


            <form method="POST" action="{{ route('documents.submit',$document->id) }}">


                @csrf


                <div class="modal-header">

                    <h5>
                        Send Document
                    </h5>

                </div>



                <div class="modal-body">


                    <label>
                        Select User
                    </label>


                    <select name="assigned_to" class="form-control" required>


                        <option value="">
                            Select User
                        </option>


                        @foreach(
                        \App\Models\User::all()
                        as $user
                        )


                        <option value="{{ $user->id }}">

                            {{ $user->name }}

                        </option>


                        @endforeach


                    </select>



                    <br>


                    <label>
                        Remarks
                    </label>


                    <textarea name="remarks" class="form-control"></textarea>



                </div>




                <div class="modal-footer">


                    <button class="btn btn-primary">

                        Send

                    </button>


                </div>


            </form>


        </div>


    </div>


</div>