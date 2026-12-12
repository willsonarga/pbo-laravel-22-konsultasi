<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    protected $fillable = [
        'doctor_id',
        'schedule_date',
        'start_time',
        'end_time',
        'consultation_type',
        'is_available',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'schedule_date' => 'date',
            'is_available' => 'boolean',
        ];
    }

    // Jadwal dimiliki oleh satu dokter
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    // Satu jadwal dapat memiliki banyak riwayat reservasi
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
