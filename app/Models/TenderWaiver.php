<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TenderWaiver extends Model
{
    use SoftDeletes;

    protected $guarded = ['*'];

    protected function casts(): array
    {
        return ['draft_data' => 'array', 'current_version' => 'integer',
            'submitted_at' => 'datetime', 'completed_at' => 'datetime'];
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(TenderWaiverRevision::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(TenderWaiverAttachment::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(TenderWaiverEvent::class);
    }
}
