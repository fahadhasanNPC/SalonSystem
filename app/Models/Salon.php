<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Salon extends Model
{
    public const WEEKDAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    protected $fillable = [
        'owner_id',
        'name',
        'description',
        'location',
        'phone',
        'opening_time',
        'closing_time',
        'weekly_closing',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(SalonImage::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public function timeSlots(): HasMany
    {
        return $this->hasMany(TimeSlot::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function jobPostings(): HasMany
    {
        return $this->hasMany(JobPosting::class);
    }

    public function salaryPayments(): HasMany
    {
        return $this->hasMany(SalaryPayment::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** First uploaded image, or null (views fall back to a coloured initial). */
    public function getCoverUrlAttribute(): ?string
    {
        $image = $this->images->first();

        return $image ? $image->url : null;
    }

    public function getHoursLabelAttribute(): ?string
    {
        if (! $this->opening_time || ! $this->closing_time) {
            return null;
        }

        return Carbon::parse($this->opening_time)->format('g:i A')
            . ' to '
            . Carbon::parse($this->closing_time)->format('g:i A');
    }
}
