<?php

namespace App\Models\Training;

use Illuminate\Database\Eloquent\Model;


class TrainingCertificate extends Model
{

    protected $primaryKey='certificate_id';


    protected $fillable=[

        'training_allocation_id',

        'certificate_no',

        'certificate_title',

        'issued_date',

        'valid_from',

        'valid_until',

        'certificate_file',

        'status',

        'generated_by',

        'revoked_by',

        'revoked_reason'

    ];



    public function allocation()
    {

        return $this->belongsTo(

            TrainingAllocation::class,

            'training_allocation_id'

        );

    }


}