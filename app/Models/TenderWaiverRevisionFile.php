<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenderWaiverRevisionFile extends Model
{
    public $timestamps = false;

    protected $guarded = ['*'];

    public function revision(): BelongsTo
    {
        return $this->belongsTo(TenderWaiverRevision::class, 'revision_id');
    }

    public function attachment(): BelongsTo
    {
        return $this->belongsTo(TenderWaiverAttachment::class, 'attachment_id');
    }
}
