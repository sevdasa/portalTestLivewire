<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password', 'birthday', 'avatar',])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_purchase_officer' => 'boolean',
            'ad_synced_at' => 'datetime',
            'can_manage_news' => 'boolean',
            'can_manage_tender_waiver_settings' => 'boolean',
            'signature_updated_at' => 'datetime',
            'can_manage_mission_settings' => 'boolean',


        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1) . Str::substr($initials, -1)
            : $initials;
    }
    public function manager(): BelongsTo
    {
        return $this->belongsTo(self::class, 'manager_id');
    }

    public function directReports(): HasMany
    {
        return $this->hasMany(self::class, 'manager_id');
    }

    public function purchaseRequests(): HasMany
    {
        return $this->hasMany(PurchaseRequest::class, 'requester_id');
    }

    public function purchaseTasks(): HasMany
    {
        return $this->hasMany(PurchaseTask::class, 'assignee_id');
    }

    public function pendingPurchaseTasks(): HasMany
    {
        return $this->purchaseTasks()
            ->where('status', PurchaseTask::STATUS_PENDING);
    }

    public function purchaseAlerts(): HasMany
    {
        return $this->hasMany(PurchaseAlert::class, 'user_id');
    }

    public function unreadPurchaseAlerts(): HasMany
    {
        return $this->purchaseAlerts()
            ->whereNull('read_at');
    }

    protected function honorific(): Attribute
    {
        return Attribute::make(
            get: fn(mixed $value, array $attributes): string => match ($attributes['gender'] ?? null) {
                'female' => 'سرکار خانم',
                'male' => 'جناب آقای',
                default => '',
            },
        );
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: fn(): ?string => $this->avatar
                ? Storage::disk('public')->url($this->avatar)
                : null,
        );
    }
}
