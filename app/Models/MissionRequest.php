<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MissionRequest extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'draft_data' => 'array',
            'current_version' => 'integer',
        ];
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(MissionRevision::class);
    }
    public function attachments(): HasMany
    {
        return $this->hasMany(MissionAttachment::class)
            ->orderBy('id');
    }
}
