<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id',
        'schedule_id',
        'booking_code',
        'status',
        'complaint',
        'booked_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'booked_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    // Reservasi dimiliki oleh satu pasien
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // Reservasi menggunakan satu jadwal dokter
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    // Reservasi memiliki satu catatan konsultasi
    public function consultationRecord(): HasOne
    {
        return $this->hasOne(ConsultationRecord::class);
    }
}
