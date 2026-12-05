<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Appointment extends Model
{
    public const PENDING = 'pending';
    public const CONFIRMED = 'confirmed';
    public const COMPLETED = 'completed';
    public const CANCELLED = 'cancelled';

    protected $fillable = [
        'customer_id',
        'salon_id',
        'service_id',
        'time_slot_id',
        'date',
        'time',
        'status',
        'price',
        'has_paid_deposit',
        'deposit_amount',
        'discounted_price',
        'payment_method',
        'payment_status',
        'transaction_id',
    ];

    protected $casts = [
        'date' => 'date',
        'price' => 'float',
        'deposit_amount' => 'float',
        'discounted_price' => 'float',
        'has_paid_deposit' => 'boolean',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function salon(): BelongsTo
    {
        return $this->belongsTo(Salon::class);
    }

    public function service(): BelongsTo
    {
        // withTrashed: an appointment must still show its service after the owner removes it.
        return $this->belongsTo(Service::class)->withTrashed();
    }

    public function timeSlot(): BelongsTo
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    // ---- Pricing rules -------------------------------------------------

    public static function depositFor(float $price): float
    {
        return round($price * config('salon.deposit_rate'), 2);
    }

    public static function discountedFor(float $price): float
    {
        return round($price * (1 - config('salon.discount_rate')), 2);
    }

    /** What the customer ultimately owes for the service. */
    public function getFinalPriceAttribute(): float
    {
        if ($this->has_paid_deposit && $this->discounted_price > 0) {
            return $this->discounted_price;
        }

        return (float) $this->price;
    }

    // ---- State helpers -------------------------------------------------

    public function isCancellable(): bool
    {
        return in_array($this->status, [self::PENDING, self::CONFIRMED], true);
    }

    public function canPayDeposit(): bool
    {
        return ! $this->has_paid_deposit && $this->isCancellable();
    }

    public function getTimeLabelAttribute(): string
    {
        return Carbon::parse($this->time)->format('g:i A');
    }
}
