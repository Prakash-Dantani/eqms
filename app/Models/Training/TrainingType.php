<?php

namespace App\Models\Training;

use Illuminate\Database\Eloquent\Model;

class TrainingType extends Model
{

    protected $primaryKey='training_type_id';

    protected $fillable=[

        'training_type_name',

        'training_type_code',

        'description',

        'is_mandatory',

        'is_active',

        'display_order',

        'owner_id',

        'created_by',

        'updated_by'

    ];

}