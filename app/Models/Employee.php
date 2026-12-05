<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $fillable = ['salon_id', 'name', 'role', 'image'];

    public function salon(): BelongsTo
    {
        return $this->belongsTo(Salon::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
