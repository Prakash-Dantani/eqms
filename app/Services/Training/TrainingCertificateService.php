<?php

namespace App\Services\Training;


use App\Models\Training\TrainingCertificate;
use App\Models\Training\TrainingAllocation;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;



class TrainingCertificateService
{


    /**
     * Certificate Listing
     */
    public function getAll($search = null)
    {

        return TrainingCertificate::with([

            'allocation.schedule',

            'allocation.employee'

        ])
        ->when($search,function($query) use($search){

            $query->where(
                'certificate_no',
                'LIKE',
                "%{$search}%"
            );

        })
        ->orderBy(
            'certificate_id',
            'DESC'
        )
        ->paginate(15)
        ->withQueryString();


    }








    /**
     * Get Certificate
     */
    public function getById($id)
    {

        return TrainingCertificate::with([

            'allocation.schedule',

            'allocation.employee',

            'allocation.training'

        ])
        ->findOrFail($id);

    }









    /**
     * Generate Certificate
     */
    public function generate($allocationId)
    {

        DB::beginTransaction();


        try {


            $allocation = TrainingAllocation::with([

                'schedule',

                'employee',

                'training'

            ])
            ->findOrFail($allocationId);





            $this->checkEligibility(
                $allocation
            );






            $existing = TrainingCertificate::where(

                'training_allocation_id',

                $allocationId

            )
            ->where(
                'status',
                'Generated'
            )
            ->first();





            if($existing)
            {

                return $existing;

            }








            $certificate = TrainingCertificate::create([


                'training_allocation_id'=>$allocationId,


                'certificate_no'=>$this->generateCertificateNumber(),


                'certificate_title'=>

                    $allocation->training->training_name
                    .
                    ' Training Certificate',



                'issued_date'=>now()->toDateString(),


                'valid_from'=>now()->toDateString(),



                'status'=>'Generated',



                'generated_by'=>Auth::id()


            ]);





            DB::commit();


            return $certificate;



        }
        catch(\Exception $e)
        {


            DB::rollBack();


            throw $e;


        }


    }









    /**
     * Eligibility Check
     */
    private function checkEligibility(
        $allocation
    )
    {


        if(
            $allocation->attendance_status
            !=
            'Present'
        )
        {

            throw new \Exception(
                'Certificate cannot be generated. Attendance not completed.'
            );

        }




        if(
            $allocation->result
            !=
            'Pass'
        )
        {

            throw new \Exception(
                'Certificate cannot be generated. Employee has not passed exam.'
            );

        }


        return true;


    }









    /**
     * Certificate Number
     */
    private function generateCertificateNumber()
    {


        $year=date('Y');



        $lastCertificate = TrainingCertificate::where(

            'certificate_no',

            'LIKE',

            'CERT-'.$year.'-%'

        )
        ->orderBy(
            'certificate_id',
            'DESC'
        )
        ->first();




        if($lastCertificate)
        {


            $lastNumber = intval(

                substr(

                    $lastCertificate->certificate_no,

                    -6

                )

            );


            $number=$lastNumber+1;


        }
        else
        {

            $number=1;

        }






        return

        'CERT-'.$year.'-'.

        str_pad(

            $number,

            6,

            '0',

            STR_PAD_LEFT

        );


    }









    /**
     * Revoke Certificate
     */
    public function revoke(
        $id,
        $reason
    )
    {


        $certificate=$this->getById($id);



        $certificate->update([


            'status'=>'Revoked',


            'revoked_by'=>Auth::id(),


            'revoked_reason'=>$reason


        ]);



        return $certificate;


    }

}