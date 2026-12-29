<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

// Sample audit entries
class AuditLogSeeder extends Seeder
{
    public function run(): void
    {
        if (! class_exists(Patient::class)) {
            return;
        }

        $admin = User::where('email', 'admin@clinic.test')->firstOrFail();

        foreach (Patient::limit(10)->get() as $patient) {
            AuditLog::create(['actor_user_id' => $admin->user_id, 'action' => 'created', 'entity_type' => 'Patient', 'entity_id' => $patient->patient_id]);
        }
    }
}
