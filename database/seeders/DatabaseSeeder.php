<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Order matters. A seeder that is not merged yet is skipped.
        $seeders = [RoleUserSeeder::class, DoctorSeeder::class, PatientSeeder::class,
            AppointmentSeeder::class, MedicalRecordSeeder::class, AuditLogSeeder::class];

        foreach ($seeders as $seeder) {
            if (class_exists($seeder)) {
                $this->call($seeder);
            }
        }
    }
}
