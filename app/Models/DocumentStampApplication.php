<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentStampApplication extends Model
{
    protected $table = 'document_stamp_applications';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'document_id',
        'stamp_id',
        'approved_by',
        'position',
        'page_mode',
        'page_from',
        'page_to',
        'specific_pages',
        'original_pdf',
        'stamped_pdf',
        'stamped_pdf_name',
        'applied_at',
    ];

    protected $casts = [
        'specific_pages' => 'array',
        'applied_at' => 'datetime',
    ];

    public function stamp()
    {
        return $this->belongsTo(
            StampMaster::class,
            'stamp_id',
            'stamp_id'
        );
    }

    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id');
    }
}
