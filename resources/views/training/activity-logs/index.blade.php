<x-app-layout>

    <div class="page-header">

        <div>
            <h1 class="page-title">Departments</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">DMS</li>
                    <li class="breadcrumb-item active">Departments</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="container-fluid">


        <div class="card">


            <div class="card-header">

                <h4>

                    Training Activity Logs

                </h4>

            </div>



            <div class="card-body table-responsive">


                <table class="table table-bordered">


                    <thead>

                        <tr>

                            <th>
                                #
                            </th>

                            <th>
                                Module
                            </th>

                            <th>
                                Action
                            </th>

                            <th>
                                Description
                            </th>

                            <th>
                                Performed By
                            </th>

                            <th>
                                Date
                            </th>


                        </tr>

                    </thead>



                    <tbody>


                        @foreach($logs as $log)


                        <tr>


                            <td>

                                {{ $loop->iteration }}

                            </td>


                            <td>

                                {{ $log->module }}

                            </td>


                            <td>

                                <span class="badge bg-info">

                                    {{ $log->action }}

                                </span>

                            </td>



                            <td>

                                {{ $log->description }}

                            </td>



                            <td>

                                {{ $log->user->name ?? '-' }}

                            </td>


                            <td>

                                {{ $log->created_at }}

                            </td>


                        </tr>


                        @endforeach


                    </tbody>


                </table>


                {{ $logs->links() }}


            </div>


        </div>


    </div>

</x-app-layout>