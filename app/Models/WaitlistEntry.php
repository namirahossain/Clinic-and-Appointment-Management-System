<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WaitlistEntry extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'requested_date',
        'preferred_start_time',
        'preferred_end_time',
        'reason',
        'status',
        'promoted_appointment_id',
        'promoted_at',
        'expires_at'
    ];

    protected function casts(): array
    {
        return [
            'requested_date' => 'date',
            'promoted_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    // A waitlist entry belongs to one patient
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // A waitlist entry belongs to one doctor
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    // The appointment created after promotion
    public function promotedAppointment(): BelongsTo
    {
        return $this->belongsTo(
            Appointment::class,
            'promoted_appointment_id'
        );
    }
}