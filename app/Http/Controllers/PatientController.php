<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $patients = Patient::query()
            ->when($search !== '', function ($query) use ($search) {
                foreach (explode(' ', $search) as $term) {
                    $query->where(fn ($q) => $q->whereLike('first_name', "%{$term}%")->orWhereLike('last_name', "%{$term}%"));
                }
            })
            ->orderBy('last_name')->paginate(10)->withQueryString();

        // Live search asks for the table only
        return view($request->ajax() ? 'patients._table' : 'patients.index', compact('patients', 'search'));
    }

    public function create()
    {
        return view('patients.form', ['patient' => new Patient]);
    }

    public function store(Request $request)
    {
        $patient = Patient::create($this->validated($request));

        return redirect()->route('patients.show', $patient)->with('success', 'Patient added.');
    }

    public function show(Patient $patient)
    {
        $patient->load(['appointments' => fn ($q) => $q->with('doctor')->latest('scheduled_at')]);

        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.form', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $patient->update($this->validated($request));

        return redirect()->route('patients.show', $patient)->with('success', 'Patient updated.');
    }

    public function photo(Patient $patient)
    {
        abort_unless($patient->photo_path && Storage::disk('local')->exists($patient->photo_path), 404);

        return Storage::disk('local')->response($patient->photo_path);
    }

    public function destroy(Patient $patient)
    {
        if ($patient->appointments()->whereIn('status', \App\Models\Appointment::ACTIVE)->exists()) {
            return back()->with('error', 'Cancel this patient\'s scheduled appointments first.');
        }
        $patient->delete();

        return redirect()->route('patients.index')->with('success', 'Patient deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today', 'after:1900-01-01'],
            'gender' => ['required', 'in:Female,Male'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+ ()-]{7,20}$/'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Photos stay private: only signed-in users can open them
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('patients', 'local');
        }
        unset($data['photo']);

        return $data;
    }
}
