<?php

namespace App\Models;

use App\Enums\TenderWaiverRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenderWaiverApprover extends Model
{
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'role' => TenderWaiverRole::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
