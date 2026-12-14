<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_cannot_access_admin_dashboard(): void
    {
        $patient = User::factory()->create([
            'role' => 'patient',
        ]);

        $response = $this
            ->actingAs($patient)
            ->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_admin_cannot_access_patient_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this
            ->actingAs($admin)
            ->get(route('patient.dashboard'));

        $response->assertForbidden();
    }

    public function test_patient_cannot_access_doctor_dashboard(): void
    {
        $patient = User::factory()->create([
            'role' => 'patient',
        ]);

        $response = $this
            ->actingAs($patient)
            ->get(route('doctor.dashboard'));

        $response->assertForbidden();
    }

    public function test_patient_cannot_access_admin_reports(): void
    {
        $patient = User::factory()->create([
            'role' => 'patient',
        ]);

        $response = $this
            ->actingAs($patient)
            ->get(route('admin.reports.index'));

        $response->assertForbidden();
    }

    public function test_doctor_cannot_access_admin_dashboard(): void
    {
        $doctor = User::factory()->create([
            'role' => 'doctor',
        ]);

        $response = $this
            ->actingAs($doctor)
            ->get(route('admin.dashboard'));

        $response->assertForbidden();
    }
}
