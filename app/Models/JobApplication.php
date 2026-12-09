<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    public const STATUSES = ['new', 'shortlisted', 'interview', 'hired', 'rejected'];

    protected $fillable = [
        'job_posting_id', 'employee_id', 'name', 'email', 'phone', 'message', 'cv_path', 'status', 'owner_note',
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class, 'job_posting_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
