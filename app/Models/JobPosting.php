<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosting extends Model
{
    public const TYPES = [
        'full_time' => 'Full time',
        'part_time' => 'Part time',
        'contract' => 'Contract',
        'internship' => 'Internship',
    ];

    protected $fillable = [
        'salon_id', 'title', 'employment_type', 'location', 'salary_min', 'salary_max',
        'openings', 'description', 'requirements', 'benefits', 'closes_on', 'status',
    ];

    protected $casts = [
        'closes_on' => 'date',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
    ];

    public function salon(): BelongsTo
    {
        return $this->belongsTo(Salon::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    /** Listed publicly: marked open and not past its closing date. */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'open')
            ->where(function (Builder $q) {
                $q->whereNull('closes_on')->orWhereDate('closes_on', '>=', today());
            });
    }

    public function getIsOpenAttribute(): bool
    {
        return $this->status === 'open' && (! $this->closes_on || $this->closes_on->gte(today()));
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->employment_type] ?? $this->employment_type;
    }

    public function getSalaryLabelAttribute(): string
    {
        $c = config('salon.currency');
        $min = $this->salary_min !== null ? (float) $this->salary_min : null;
        $max = $this->salary_max !== null ? (float) $this->salary_max : null;

        if ($min && $max && $min != $max) {
            return $c . number_format($min, 0) . ' to ' . $c . number_format($max, 0) . ' a month';
        }
        if ($min || $max) {
            return $c . number_format($max ?: $min, 0) . ' a month';
        }

        return 'Salary to be discussed';
    }
}
