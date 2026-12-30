<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with('specialty')->orderBy('last_name')->paginate(10);

        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.form', ['doctor' => new Doctor(['is_active' => true]), 'specialties' => Specialty::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + [
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'min:8'],
        ]);

        $doctor = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['first_name'].' '.$data['last_name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            return Doctor::create($data + ['user_id' => $user->user_id]);
        });

        return redirect()->route('doctors.show', $doctor)->with('success', 'Doctor added. Now add a schedule.');
    }

    public function show(Doctor $doctor)
    {
        $doctor->load(['specialty', 'user', 'schedules' => fn ($q) => $q->orderBy('day_of_week')->orderBy('start_time')]);

        return view('doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.form', ['doctor' => $doctor, 'specialties' => Specialty::orderBy('name')->get()]);
    }

    public function update(Request $request, Doctor $doctor)
    {
        $doctor->update($request->validate($this->rules($doctor)));

        return redirect()->route('doctors.show', $doctor)->with('success', 'Doctor updated.');
    }

    public function destroy(Doctor $doctor)
    {
        if ($doctor->appointments()->exists() || $doctor->medicalRecords()->withTrashed()->exists()) {
            return back()->with('error', 'This doctor has appointments. Set the doctor to inactive instead.');
        }
        DB::transaction(function () use ($doctor) {
            $doctor->user->update(['is_active' => false]);
            $doctor->delete();
        });

        return redirect()->route('doctors.index')->with('success', 'Doctor deleted.');
    }

    private function rules(?Doctor $doctor = null): array
    {
        return [
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'specialty_id' => ['required', 'exists:specialties,specialty_id'],
            'license_number' => ['required', 'string', 'max:50', Rule::unique('doctors', 'license_number')->ignore($doctor?->doctor_id, 'doctor_id')],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
