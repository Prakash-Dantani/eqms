<x-app-layout>

    <div class="page-header">
        <div>
            <h1 class="page-title">Training Allocation</h1>
            <p class="page-subtitle">DMS / Training Allocation</p>
        </div>

    </div>

    <div class="container-fluid">


        <div class="card">


            <div class="card-header">


                <h4>

                    Training Detail

                </h4>


            </div>




            <div class="card-body">



                <table class="table table-bordered">


                    <tr>

                        <th>
                            Training
                        </th>


                        <td>

                            {{ 
$allocation->schedule
->trainingMaster
->training_name
}}

                        </td>


                    </tr>



                    <tr>

                        <th>
                            Employee
                        </th>


                        <td>

                            {{ $allocation->employee->name }}

                        </td>


                    </tr>



                    <tr>

                        <th>
                            Status
                        </th>


                        <td>

                            {{ $allocation->status }}

                        </td>


                    </tr>




                    <tr>

                        <th>
                            Attendance
                        </th>


                        <td>


                            <form method="POST"
                                action="{{ route('training-allocations.attendance',$allocation->training_allocation_id) }}">


                                @csrf



                                <select name="attendance_status" class="form-control">


                                    <option value="Pending">

                                        Pending

                                    </option>


                                    <option value="Present">

                                        Present

                                    </option>


                                    <option value="Absent">

                                        Absent

                                    </option>


                                </select>


                                <br>


                                <button class="btn btn-success btn-sm">


                                    Update Attendance


                                </button>


                            </form>



                        </td>


                    </tr>



                </table>



            </div>


        </div>


    </div>


</x-app-layout>