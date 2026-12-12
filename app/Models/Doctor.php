<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    protected $fillable = [
        'user_id',
        'specialty_id',
        'license_number',
        'phone',
        'bio',
        'consultation_fee',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'consultation_fee' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // Profil dokter terhubung dengan satu akun pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Dokter memiliki satu spesialisasi
    public function specialty(): BelongsTo
    {
        return $this->belongsTo(Specialty::class);
    }

    // Satu dokter memiliki banyak jadwal praktik
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
