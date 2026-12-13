<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TenderWaiverRevision extends Model
{
    public $timestamps = false;

    protected $guarded = ['*'];

    protected function casts(): array
    {
        return ['version' => 'integer', 'form_data' => 'array',
            'approval_plan' => 'array', 'submitted_at' => 'datetime'];
    }

    public function waiver(): BelongsTo
    {
        return $this->belongsTo(TenderWaiver::class, 'tender_waiver_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(TenderWaiverTask::class, 'revision_id')->orderBy('position');
    }

    public function files(): HasMany
    {
        return $this->hasMany(TenderWaiverRevisionFile::class, 'revision_id');
    }

    public function attachments(): BelongsToMany
    {
        return $this->belongsToMany(TenderWaiverAttachment::class,
            'tender_waiver_revision_files', 'revision_id', 'attachment_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(TenderWaiverEvent::class, 'revision_id');
    }
}
