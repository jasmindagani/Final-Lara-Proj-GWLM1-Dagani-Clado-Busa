<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

// Sample patients
class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $people = [['Juan', 'Dela Cruz'], ['Rosa', 'Villanueva'], ['Pedro', 'Castillo'], ['Elena', 'Navarro'], ['Miguel', 'Salazar'],
            ['Sofia', 'Lim'], ['Andres', 'Tan'], ['Bea', 'Domingo'], ['Carlo', 'Pascual'], ['Diana', 'Mercado'],
            ['Enzo', 'Rivera'], ['Faith', 'Gonzales'], ['Gino', 'Soriano'], ['Hannah', 'Ocampo'], ['Ivan', 'Marquez']];

        collect($people)->each(fn ($p, $i) => Patient::create([
            'first_name' => $p[0], 'last_name' => $p[1],
            'date_of_birth' => now()->subYears(8 + $i * 4)->subDays($i * 23)->toDateString(),
            'gender' => in_array($i, [1, 3, 5, 7, 9, 11, 13]) ? 'Female' : 'Male',
            'phone' => sprintf('0900 000 %04d', $i + 1),
        ]));
    }
}
