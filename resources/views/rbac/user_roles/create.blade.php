<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Role</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">DMS</li>
                    <li class="breadcrumb-item active">Create Role</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="container-fluid">


        <div class="card">


            <div class="card-header">

                <h5>
                    Create Role
                </h5>

            </div>



            <div class="card-body">


                <form method="POST" action="{{ route('roles.store') }}">


                    @csrf



                    <div class="mb-3">

                        <label>
                            Role Name
                        </label>


                        <input type="text" name="role_name" class="form-control" value="{{ old('role_name') }}">


                        @error('role_name')

                        <span class="text-danger">
                            {{ $message }}
                        </span>

                        @enderror


                    </div>




                    <div class="mb-3">


                        <label>
                            Description
                        </label>


                        <textarea name="description" class="form-control">{{ old('description') }}</textarea>


                    </div>




                    <div class="mb-3">


                        <label>
                            Status
                        </label>


                        <select name="is_active" class="form-control">


                            <option value="1">
                                Active
                            </option>


                            <option value="0">
                                Inactive
                            </option>


                        </select>


                    </div>





                    <button class="btn btn-success">

                        Save

                    </button>


                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">

                        Back

                    </a>



                </form>


            </div>


        </div>


    </div>

</x-app-layout>