<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleException extends Model
{
    protected $fillable = [
        'doctor_id',
        'exception_date',
        'start_time',
        'end_time',
        'exception_type',
        'reason'
    ];

    protected function casts(): array
    {
        return [
            'exception_date' => 'date',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
}