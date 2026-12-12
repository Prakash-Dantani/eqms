<x-app-layout>

      <div class="page-header">

            <div>
                  <h1 class="page-title">Role</h1>
                  <div>
                        <ol class="breadcrumb">
                              <li class="breadcrumb-item">DMS</li>
                              <li class="breadcrumb-item active">Edit Role</li>
                        </ol>
                  </div>
            </div>
      </div>


      <div class="container-fluid">


            <div class="card">


                  <div class="card-header">


                        <h5>

                              Assign Roles

                        </h5>


                  </div>



                  <div class="card-body">


                        <div class="mb-3">


                              <strong>User:</strong>

                              {{ $user->name }}


                              <br>


                              <strong>Email:</strong>

                              {{ $user->email }}


                        </div>





                        <form method="POST" action="{{ route('user-roles.store',$user->id) }}">


                              @csrf




                              <div class="row">


                                    @foreach($roles as $role)


                                    <div class="col-md-4 mb-3">


                                          <div class="card">


                                                <div class="card-body">



                                                      <div class="form-check">


                                                            <input class="form-check-input" type="checkbox" name="roles[]"
                                                                  value="{{ $role->role_id }}" id="role_{{ $role->role_id }}" @if( in_array(
                                                                  $role->role_id,
                                                            $assignedRoles
                                                            )
                                                            )

                                                            checked

                                                            @endif


                                                            >


                                                            <label class="form-check-label" for="role_{{ $role->role_id }}">


                                                                  <strong>

                                                                        {{ $role->role_name }}

                                                                  </strong>


                                                                  <br>


                                                                  <small class="text-muted">

                                                                        {{ $role->description }}

                                                                  </small>



                                                            </label>



                                                      </div>


                                                </div>


                                          </div>


                                    </div>



                                    @endforeach


                              </div>





                              <button class="btn btn-success">

                                    Save Roles

                              </button>



                              <a href="{{ route('user-roles.index') }}" class="btn btn-secondary">

                                    Back

                              </a>



                        </form>


                  </div>


            </div>


      </div>



</x-app-layout>