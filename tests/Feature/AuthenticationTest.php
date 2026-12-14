<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_register_as_patient(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Andi Saputra',
            'email' => 'andi@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',

            // Pengguna tidak boleh memilih role sendiri.
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('patient.dashboard'));

        $this->assertAuthenticated();

        $user = User::where('email', 'andi@example.com')->firstOrFail();

        $this->assertSame('patient', $user->role);

        $this->assertDatabaseHas('users', [
            'email' => 'andi@example.com',
            'role' => 'patient',
        ]);

        $this->assertDatabaseHas('patients', [
            'user_id' => $user->id,
        ]);
    }

    public function test_patient_can_login(): void
    {
        $user = User::factory()->create([
            'role' => 'patient',
            'password' => Hash::make('Password123!'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'Password123!',
        ]);

        $response->assertRedirect(route('patient.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create([
            'role' => 'patient',
            'password' => Hash::make('Password123!'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'WrongPassword123!',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create([
            'role' => 'patient',
        ]);

        $response = $this
            ->actingAs($user)
            ->post(route('logout'));

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
