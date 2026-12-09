<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class SalaryPayment extends Model
{
    public const METHODS = ['cash' => 'Cash', 'bank' => 'Bank transfer', 'bkash' => 'bKash', 'nagad' => 'Nagad'];

    protected $fillable = [
        'salon_id', 'employee_id', 'period', 'base_amount', 'bonus', 'deduction',
        'net_amount', 'status', 'method', 'reference', 'note', 'paid_on',
    ];

    protected $casts = [
        'paid_on' => 'date',
        'base_amount' => 'decimal:2',
        'bonus' => 'decimal:2',
        'deduction' => 'decimal:2',
        'net_amount' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function salon(): BelongsTo
    {
        return $this->belongsTo(Salon::class);
    }

    public function getIsPaidAttribute(): bool
    {
        return $this->status === 'paid';
    }

    public function getPeriodLabelAttribute(): string
    {
        return Carbon::createFromFormat('Y-m-d', $this->period . '-01')->format('F Y');
    }
}
