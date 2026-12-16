<?php

namespace App\Services\Training;


use App\Models\Training\TrainingActivityLog;
use Illuminate\Support\Facades\Auth;


class TrainingActivityLogService
{


    public function create(

        string $module,

        string $action,

        ?string $description=null,

        ?string $referenceType=null,

        ?int $referenceId=null,

        ?array $oldData=null,

        ?array $newData=null

    )
    {


        return TrainingActivityLog::create([


            'module'=>$module,


            'reference_type'=>$referenceType,


            'reference_id'=>$referenceId,


            'action'=>strtoupper($action),


            'description'=>$description,


            'old_data'=>$oldData,


            'new_data'=>$newData,


            'performed_by'=>Auth::id(),


            'ip_address'=>request()->ip(),


            'user_agent'=>request()->userAgent()


        ]);

    }





    public function getByReference(

        string $type,

        int $id

    )
    {

        return TrainingActivityLog::with('user')

            ->where(
                'reference_type',
                $type
            )

            ->where(
                'reference_id',
                $id
            )

            ->latest()

            ->get();

    }





    public function getAll()
    {

        return TrainingActivityLog::with('user')

            ->latest()

            ->paginate(20);

    }


}