<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TenderWaiverAttachment extends Model
{
    use SoftDeletes;

    protected $guarded = ['*'];

    protected function casts(): array
    {
        return ['size_bytes' => 'integer'];
    }

    public function waiver(): BelongsTo
    {
        return $this->belongsTo(TenderWaiver::class, 'tender_waiver_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function revisionFiles(): HasMany
    {
        return $this->hasMany(TenderWaiverRevisionFile::class, 'attachment_id');
    }

    public function revisions(): BelongsToMany
    {
        return $this->belongsToMany(TenderWaiverRevision::class,
            'tender_waiver_revision_files', 'attachment_id', 'revision_id');
    }
}
