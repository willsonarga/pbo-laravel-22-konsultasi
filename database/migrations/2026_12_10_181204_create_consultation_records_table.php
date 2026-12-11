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
        Schema::create('consultation_records', function (Blueprint $table) {
            $table->id();

            // Hubungan dengan reservasi
            $table->foreignId('appointment_id')
                ->unique()
                ->constrained('appointments')
                ->restrictOnDelete();

            // Hasil konsultasi
            $table->text('consultation_summary');

            $table->text('diagnosis')->nullable();

            $table->text('recommendations')->nullable();

            // Jadwal tindak lanjut
            $table->date('follow_up_date')->nullable();

            // Waktu pencatatan
            $table->timestamp('recorded_at')->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_records');
    }
};
