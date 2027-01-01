<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    protected $fillable = [
        'user_id',
        'department_id',
        'license_number',
        'specialization',
        'qualification',
        'experience_years',
        'consultation_fee',
        'bio',
        'is_available'
    ];

    protected function casts(): array
    {
        return [
            'consultation_fee' => 'decimal:2',
            'is_available' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
    public function schedules(): HasMany
{
    return $this->hasMany(DoctorSchedule::class);
}

public function scheduleExceptions(): HasMany
{
    return $this->hasMany(ScheduleException::class);
}

public function slots(): HasMany
{
    return $this->hasMany(Slot::class);
}
}