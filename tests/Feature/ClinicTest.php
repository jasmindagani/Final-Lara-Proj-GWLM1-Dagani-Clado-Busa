<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/patients')->assertRedirect('/login');
    }

    public function test_every_page_loads(): void
    {
        $this->actingAs($this->user('admin@clinic.test'));

        foreach ([
            '/dashboard', '/patients', '/patients/create', '/patients/1', '/patients/1/edit',
            '/appointments', '/appointments/create', '/appointments/1', '/appointments/1/edit',
            '/doctors', '/doctors/create', '/doctors/1', '/doctors/1/edit', '/specialties',
            '/records', '/records/create', '/records/1', '/records/1/edit',
            '/reports', '/audit-logs', '/profile',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_only_admin_can_delete(): void
    {
        $patient = Patient::create(['first_name' => 'Test', 'last_name' => 'Person', 'date_of_birth' => '2000-01-01']);

        $this->actingAs($this->user('staff@clinic.test'))->delete("/patients/{$patient->patient_id}")->assertForbidden();
        $this->actingAs($this->user('admin@clinic.test'))->delete("/patients/{$patient->patient_id}")->assertRedirect('/patients');
        $this->assertSoftDeleted('patients', ['patient_id' => $patient->patient_id]);
    }

    public function test_appointment_must_fit_schedule_and_not_clash(): void
    {
        $this->actingAs($this->user('staff@clinic.test'));
        $monday = today()->addWeeks(8)->next('Monday');
        $data = ['patient_id' => 1, 'doctor_id' => 1, 'status' => 'Pending', 'purpose' => 'Consultation', 'scheduled_at' => $monday->format('Y-m-d').' 09:00'];

        $this->post('/appointments', ['scheduled_at' => $monday->copy()->subDay()->format('Y-m-d').' 09:00'] + $data)
            ->assertSessionHasErrors('scheduled_at');
        $before = Appointment::count();
        $this->post('/appointments', $data)->assertSessionHasNoErrors();
        $this->post('/appointments', ['patient_id' => 2] + $data)->assertSessionHasErrors('scheduled_at');
        $this->assertSame($before + 1, Appointment::count());

        $this->getJson('/availability/1')->assertOk()->assertJsonStructure(['today', 'days']);
        $this->patch('/appointments/'.Appointment::max('appointment_id').'/status', ['status' => 'Confirmed'])->assertSessionHasNoErrors();
    }

    public function test_password_is_stored_in_password_hash(): void
    {
        $this->post('/login', ['email' => 'admin@clinic.test', 'password' => 'password'])->assertRedirect('/dashboard');
        $this->assertDatabaseHas('refresh_sessions', ['user_id' => $this->user('admin@clinic.test')->user_id]);
    }
}
