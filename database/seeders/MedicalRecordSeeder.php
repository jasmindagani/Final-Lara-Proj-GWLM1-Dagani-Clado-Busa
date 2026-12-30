<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use Illuminate\Database\Seeder;

// Medical records and prescriptions for completed visits
class MedicalRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (! class_exists(Appointment::class)) {
            return;
        }

        $completed = Appointment::where('status', 'Completed')->orderBy('appointment_id')->limit(12)->get();

        foreach ($completed as $i => $appointment) {
            $record = MedicalRecord::create([
                'appointment_id' => $appointment->appointment_id, 'author_doctor_id' => $appointment->doctor_id,
                'diagnosis' => 'Sample diagnosis (demo data)', 'treatment' => 'Sample treatment plan (demo data)',
                'notes' => 'Follow up if symptoms persist.',
            ]);
            $record->prescriptions()->create([
                'medication_name' => 'Sample Medicine '.chr(65 + $i),
                'dosage' => 'As directed (demo)', 'instructions' => 'Demo data only.',
            ]);
        }
    }
}
