<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function store(Request $request, MedicalRecord $record)
    {
        $record->prescriptions()->create($this->validated($request));

        return back()->with('success', 'Prescription added.');
    }

    public function update(Request $request, Prescription $prescription)
    {
        $prescription->update($this->validated($request));

        return back()->with('success', 'Prescription updated.');
    }

    public function destroy(Prescription $prescription)
    {
        $prescription->delete();

        return back()->with('success', 'Prescription deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'medication_name' => ['required', 'max:100'],
            'dosage' => ['required', 'max:100'],
            'instructions' => ['nullable', 'max:500'],
        ]);
    }
}
