<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenderWaiverTask extends Model
{
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return ['position' => 'integer', 'acted_at' => 'datetime'];
    }

    public function revision(): BelongsTo
    {
        return $this->belongsTo(TenderWaiverRevision::class, 'revision_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acted_by');
    }
}
