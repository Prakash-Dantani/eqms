<x-app-layout>

    <div class="page-header">
        <div>
            <h1 class="page-title">Training Questionnaire</h1>
            <p class="page-subtitle">Training / Questionnaire Detail</p>
        </div>

        @if(\App\Helpers\PermissionHelper::can('training-questionnaire.create'))
        <a href="{{ route('training-questionnaires.create') }}" class="btn-custom btn-custom-primary">
            <i class="bi bi-plus-circle"></i>
            Add Questionnaire
        </a>

        @endif


    </div>

    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Training</th>
                        <th>Name</th>
                        <th>Version</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                    @foreach($questionnaires as $item)
                    <tr>
                        <td>
                            {{ $item->trainingMaster->training_name }}
                        </td>

                        <td>
                            {{ $item->questionnaire_name }}
                        </td>

                        <td>
                            V{{ $item->version_no }}
                        </td>

                        <td>
                            {{ $item->status }}
                        </td>

                        <td>
                            <a href="{{ route('training-questionnaires.show',$item->questionnaire_id) }}"
                                class="btn btn-info btn-sm">
                                View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </table>

                @if($questionnaires->hasPages())
                <div class="table-footer-control mt-3">
                    <div class="w-100">
                        {{ $questionnaires->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>
                @endif

            </div>


        </div>


    </div>


</x-app-layout>