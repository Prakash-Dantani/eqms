<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Services\Training\TrainingTypeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\Training\TrainingActivityLogService;

class TrainingTypeController extends Controller
{

    protected TrainingTypeService $trainingTypeService;

protected TrainingActivityLogService $activityLog;

    public function __construct(
        TrainingTypeService $trainingTypeService,
            TrainingActivityLogService $activityLog

    ) {

        $this->trainingTypeService = $trainingTypeService;

    $this->activityLog=$activityLog;

    }

    /**
     * Listing
     */
    public function index(Request $request)
    {

        $search = $request->search;

        $trainingTypes = $this->trainingTypeService
            ->getAll($search);

        return view(
            'training.training-types.index',
            compact(
                'trainingTypes',
                'search'
            )
        );

    }

    /**
     * Create Page
     */
    public function create()
    {

        return view(
            'training.training-types.create'
        );

    }

    /**
     * Save
     */
    public function store(Request $request)
    {

        $validated = $request->validate([

            'training_type_name' => 'required|max:150',

            'training_type_code' => 'required|max:50|unique:training_types,training_type_code',

            'description' => 'nullable',

            'display_order' => 'required|integer|min:1',

            'is_mandatory' => 'nullable',

            'is_active' => 'nullable',

        ]);

        DB::beginTransaction();

        try {

            $validated['is_mandatory'] = $request->has('is_mandatory');

            $validated['is_active'] = $request->has('is_active');

            $validated['created_by'] = Auth::id();

            $trainingType = $this->trainingTypeService
                ->create($validated);

            /*
            |--------------------------------------------------------------------------
            | Audit Log
            |--------------------------------------------------------------------------
            */

            if ($this->activityLog) {

                $this->activityLog->create(

                    'TRAINING_TYPE',

                    'CREATE',

                    'Training Type Created',

                    'TrainingType',

                    $trainingType->training_type_id

                );

            }

            DB::commit();

            return redirect()

                ->route('training-types.index')

                ->with(
                    'success',
                    'Training Type created successfully.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()

                ->withInput()

                ->with(
                    'error',
                    $e->getMessage()
                );

        }

    }

    /**
     * Edit Page
     */
    public function edit($id)
    {

        $trainingType = $this->trainingTypeService
            ->getById($id);

        return view(
            'training.training-types.edit',
            compact(
                'trainingType'
            )
        );

    }

    /**
     * Update
     */
    public function update(
        Request $request,
        $id
    ) {

        $validated = $request->validate([

            'training_type_name' => 'required|max:150',

            'training_type_code' => 'required|max:50|unique:training_types,training_type_code,' . $id . ',training_type_id',

            'description' => 'nullable',

            'display_order' => 'required|integer|min:1',

            'is_mandatory' => 'nullable',

            'is_active' => 'nullable',

        ]);

        DB::beginTransaction();

        try {

            $validated['is_mandatory'] = $request->has('is_mandatory');

            $validated['is_active'] = $request->has('is_active');

            $validated['updated_by'] = Auth::id();

            $this->trainingTypeService
                ->update(
                    $id,
                    $validated
                );

            /*
            |--------------------------------------------------------------------------
            | Audit Log
            |--------------------------------------------------------------------------
            */

            if ($this->auditLogService) {

                $this->auditLogService->log(

                    0,

                    'UPDATE',

                    'Training Type Updated'

                );

            }

            DB::commit();

            return redirect()

                ->route('training-types.index')

                ->with(
                    'success',
                    'Training Type updated successfully.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()

                ->withInput()

                ->with(
                    'error',
                    $e->getMessage()
                );

        }

    }

    /**
     * Delete
     */
    public function destroy($id)
    {

        DB::beginTransaction();

        try {

            $this->trainingTypeService
                ->delete($id);

            if ($this->auditLogService) {

                $this->auditLogService->log(

                    0,

                    'DELETE',

                    'Training Type Deleted'

                );

            }

            DB::commit();

            return redirect()

                ->route('training-types.index')

                ->with(
                    'success',
                    'Training Type deleted successfully.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()

                ->with(
                    'error',
                    $e->getMessage()
                );

        }

    }

    /**
 * Change Status
 */
public function status($id)
{

    DB::beginTransaction();

    try {


        $trainingType =
            $this->trainingTypeService
                ->getById($id);



        $oldStatus =
            $trainingType->is_active;



        $trainingType->update([

            'is_active' => !$trainingType->is_active,

            'updated_by' => Auth::id()

        ]);



        /*
        |--------------------------------------------------------------------------
        | Audit Log
        |--------------------------------------------------------------------------
        */


        if($this->auditLogService){


            $this->auditLogService->log(

                0,

                'STATUS CHANGE',

                'Training Type status changed from '
                .$oldStatus
                .' to '
                .(!$oldStatus)

            );


        }



        DB::commit();



        return back()

            ->with(
                'success',
                'Status updated successfully.'
            );


    }
    catch(\Exception $e){


        DB::rollBack();


        return back()

            ->with(
                'error',
                $e->getMessage()
            );


    }

}

}