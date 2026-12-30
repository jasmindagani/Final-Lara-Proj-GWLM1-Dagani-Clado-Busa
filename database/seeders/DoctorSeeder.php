<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Role;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Database\Seeder;

// Specialties, doctors and weekly schedules
class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $specialties = collect(['General Medicine', 'Pediatrics', 'Cardiology', 'Dermatology', 'OB-Gynecology',
            'Orthopedics', 'Neurology', 'Ophthalmology', 'ENT', 'Psychiatry'])
            ->map(fn ($name) => Specialty::create(['name' => $name]));

        $staff = Role::where('name', 'Staff')->firstOrFail();

        $names = [['Maria', 'Santos'], ['Jose', 'Reyes'], ['Ana', 'Cruz'], ['Mark', 'Bautista'], ['Liza', 'Garcia'],
            ['Paolo', 'Mendoza'], ['Grace', 'Torres'], ['Ramon', 'Flores'], ['Carla', 'Ramos'], ['Noel', 'Aquino']];

        $doctors = collect($names)->map(function ($name, $i) use ($specialties, $staff) {
            $user = User::create(['role_id' => $staff->role_id, 'name' => "$name[0] $name[1]", 'email' => "doctor".($i + 1)."@clinic.test", 'password' => 'password']);
            $doctor = Doctor::create([
                'user_id' => $user->user_id, 'specialty_id' => $specialties[$i]->specialty_id,
                'license_number' => sprintf('PRC-%06d', 100100 + $i), 'first_name' => $name[0], 'last_name' => $name[1],
            ]);
            foreach (range(1, 6) as $day) {
                $doctor->schedules()->create(['day_of_week' => $day, 'start_time' => '08:00', 'end_time' => '17:00']);
            }

            return $doctor;
        });
    }
}
