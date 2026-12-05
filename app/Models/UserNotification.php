<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotification extends Model
{
    protected $table = 'user_notifications';

    protected $fillable = ['user_id', 'appointment_id', 'type', 'content', 'is_read'];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    /** Create a notification for a user (optionally linked to an appointment). */
    public static function send(int $userId, string $content, string $type = 'system', ?int $appointmentId = null): self
    {
        return static::create([
            'user_id' => $userId,
            'appointment_id' => $appointmentId,
            'type' => $type,
            'content' => $content,
        ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('is_read', false);
    }

    public function getUrlAttribute(): ?string
    {
        return $this->appointment_id ? route('appointments.show', $this->appointment_id) : null;
    }
}
