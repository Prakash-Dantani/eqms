<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StampMaster extends Model
{
    protected $table = 'stamp_masters';

    protected $primaryKey = 'stamp_id';

    public $timestamps = false;

    protected $fillable = [
        'stamp_name',
        'department_id',
        'stamp_image',
        'is_active',
        'owner_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function applications()
    {
        return $this->hasMany(
            DocumentStampApplication::class,
            'stamp_id',
            'stamp_id'
        );
    }
}
