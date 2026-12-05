<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class TimeSlot extends Model
{
    protected $fillable = ['salon_id', 'date', 'start_time', 'end_time', 'is_available'];

    protected $casts = [
        'date' => 'date',
        'is_available' => 'boolean',
    ];

    public function salon(): BelongsTo
    {
        return $this->belongsTo(Salon::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    /** Slots that start later today or on a future date. */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereDate('date', '>', today())
                ->orWhere(function (Builder $q) {
                    $q->whereDate('date', today())
                        ->where('start_time', '>', now()->format('H:i:s'));
                });
        });
    }

    public function getStartLabelAttribute(): string
    {
        return Carbon::parse($this->start_time)->format('g:i A');
    }

    public function getEndLabelAttribute(): string
    {
        return Carbon::parse($this->end_time)->format('g:i A');
    }
}
