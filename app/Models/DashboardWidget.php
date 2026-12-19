<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;



class DashboardWidget extends Model
{


    protected $primaryKey = 'widget_id';



    protected $fillable = [

        'widget_name',

        'widget_key',

        'permission_code',

        'status'

    ];



}