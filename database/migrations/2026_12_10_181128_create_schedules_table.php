<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();

            // Relasi dengan dokter
            $table->foreignId('doctor_id')
                ->constrained('doctors')
                ->restrictOnDelete();

            // Tanggal dan waktu praktik
            $table->date('schedule_date');

            $table->time('start_time');

            $table->time('end_time');

            // Jenis konsultasi
            $table->enum('consultation_type', [
                'online',
                'clinic'
            ]);

            // Ketersediaan jadwal
            $table->boolean('is_available')
                ->default(true);

            $table->text('notes')->nullable();

            $table->timestamps();

            // Mencegah dokter memiliki dua slot
            // dengan waktu mulai yang sama
            $table->unique([
                'doctor_id',
                'schedule_date',
                'start_time'
            ], 'unique_doctor_schedule');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
