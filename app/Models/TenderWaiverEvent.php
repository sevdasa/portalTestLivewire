<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenderWaiverEvent extends Model
{
    const UPDATED_AT = null;

    protected $guarded = ['*'];

    protected function casts(): array
    {
        return ['metadata' => 'array', 'created_at' => 'datetime'];
    }

    public function waiver(): BelongsTo
    {
        return $this->belongsTo(TenderWaiver::class, 'tender_waiver_id');
    }

    public function revision(): BelongsTo
    {
        return $this->belongsTo(TenderWaiverRevision::class, 'revision_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
