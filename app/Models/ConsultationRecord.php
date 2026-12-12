<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationRecord extends Model
{
    protected $fillable = [
        'appointment_id',
        'consultation_summary',
        'diagnosis',
        'recommendations',
        'follow_up_date',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'follow_up_date' => 'date',
            'recorded_at' => 'datetime',
        ];
    }

    // Catatan konsultasi dimiliki oleh satu reservasi
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
