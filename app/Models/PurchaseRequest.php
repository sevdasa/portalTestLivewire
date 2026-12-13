<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseRequest extends Model
{
    use SoftDeletes;
    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING_MANAGER = 'pending_manager';
    public const STATUS_RETURNED = 'returned';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_PENDING_PURCHASE = 'pending_purchase';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_UNFULFILLABLE = 'unfulfillable';

    protected $fillable = [
        'title',
        'description',
        'required_date',
    ];

    protected function casts(): array
    {
        return [
            'required_date' => 'date',
            'submitted_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseRequestItem::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(PurchaseTask::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(PurchaseRequestEvent::class);
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(PurchaseAlert::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'پیش‌نویس',
            self::STATUS_PENDING_MANAGER => 'در انتظار تأیید مدیر',
            self::STATUS_RETURNED => 'بازگشت برای اصلاح',
            self::STATUS_REJECTED => 'رد شده',
            self::STATUS_PENDING_PURCHASE => 'در انتظار اقدام خرید',
            self::STATUS_COMPLETED => 'تکمیل شده',
            self::STATUS_UNFULFILLABLE => 'عدم امکان خرید',
            default => 'وضعیت نامشخص',
        };
    }
}
