<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MissionRevision extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'is_senior' => 'boolean',

            'form_data' => 'array',
            'approval_plan' => 'array',
            'travel_data' => 'array',

            'submitted_at' => 'datetime',
            'issued_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(
            MissionRequest::class,
            'mission_request_id'
        );
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(MissionTask::class)
            ->orderBy('position');
    }
}
