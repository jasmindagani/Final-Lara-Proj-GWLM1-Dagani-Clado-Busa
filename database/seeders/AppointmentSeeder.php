<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Seeder;

// Past, upcoming and today's appointments
class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $patients = Patient::orderBy('patient_id')->get();
        $doctors = Doctor::orderBy('doctor_id')->get();
        if ($patients->count() < 15 || $doctors->count() < 10) {
            return; // run again after the patient and doctor seeders are merged
        }

        // 20 past and 10 upcoming appointments, never on a Sunday
        foreach (range(0, 29) as $i) {
            $past = $i < 20;
            $date = $past ? today()->subDays(($i + 1) * 7) : today()->addDays($i - 19);
            if ($date->isSunday()) {
                $date = $past ? $date->subDay() : $date->addDay();
            }

            $appointment = Appointment::create([
                'patient_id' => $patients[$i % 15]->patient_id,
                'doctor_id' => $doctors[$i % 10]->doctor_id,
                'scheduled_at' => $date->setTime(8 + $i % 9, 0),
                'status' => ! $past ? ($i % 3 === 0 ? 'Pending' : 'Confirmed') : ($i % 7 === 5 ? 'Cancelled' : 'Completed'),
                'purpose' => Appointment::PURPOSES[$i % 5],
            ]);
        }

        // A few visits for today so the dashboard is not empty (no office on Sundays)
        if (! today()->isSunday()) {
            foreach ([['09:00', 'Confirmed'], ['10:30', 'Pending'], ['13:00', 'Confirmed'], ['14:30', 'Cancelled'], ['16:00', 'Completed']] as $i => [$time, $status]) {
                Appointment::create([
                    'patient_id' => $patients[$i + 9]->patient_id, 'doctor_id' => $doctors[$i]->doctor_id,
                    'scheduled_at' => today()->setTimeFromTimeString($time), 'status' => $status,
                ]);
            }
        }
    }
}
