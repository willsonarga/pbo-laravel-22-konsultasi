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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            // Relasi dengan pasien
            $table->foreignId('patient_id')
                ->constrained('patients')
                ->restrictOnDelete();

            // Relasi dengan jadwal
            $table->foreignId('schedule_id')
                ->constrained('schedules')
                ->restrictOnDelete();

            // Kode booking unik
            $table->string('booking_code', 30)->unique();

            // Status reservasi
            $table->enum('status', [
                'pending',
                'confirmed',
                'rejected',
                'cancelled',
                'completed'
            ])->default('pending');

            // Keluhan pasien
            $table->text('complaint')->nullable();

            // Waktu reservasi
            $table->timestamp('booked_at')->useCurrent();

            // Informasi pembatalan
            $table->timestamp('cancelled_at')->nullable();

            $table->text('cancellation_reason')->nullable();

            $table->timestamps();

            // Index untuk pencarian dan filter
            $table->index(['patient_id', 'status']);
            $table->index(['schedule_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
