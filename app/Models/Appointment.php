<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'slot_id',
        'appointment_number',
        'appointment_date',
        'appointment_time',
        'booking_type',
        'status',
        'reason',
        'cancellation_reason',
        'cancelled_at',
        'booked_by'
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'cancelled_at' => 'datetime',
        ];
    }

    // An appointment belongs to one patient
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // An appointment belongs to one doctor
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    // An appointment belongs to one time slot
    public function slot(): BelongsTo
    {
        return $this->belongsTo(Slot::class);
    }

    // The user who created the appointment
    public function bookedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'booked_by');
    }

    public function waitlistEntry(): HasOne
    {
        return $this->hasOne(
            WaitlistEntry::class,
            'promoted_appointment_id'
        );
    }

    public function queueToken(): HasOne
    {
        return $this->hasOne(QueueToken::class);
    }

    public function visit(): HasOne
    {
        return $this->hasOne(Visit::class);
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class);
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(Feedback::class);
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }
}