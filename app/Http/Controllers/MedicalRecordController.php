<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicalRecordController extends Controller
{
    public function index()
    {
        $records = MedicalRecord::with(['appointment.patient', 'author'])->orderByDesc('medical_record_id')->paginate(10);

        return view('records.index', compact('records'));
    }

    public function create(Request $request)
    {
        $appointments = Appointment::with(['patient', 'doctor'])
            ->whereIn('status', ['Pending', 'Confirmed', 'Completed'])
            ->whereDoesntHave('medicalRecord')
            ->latest('scheduled_at')->get();
        $record = new MedicalRecord(['appointment_id' => $request->query('appointment_id')]);

        return view('records.form', compact('record', 'appointments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + ['appointment_id' => ['required', 'exists:appointments,appointment_id']]);
        $appointment = Appointment::findOrFail($data['appointment_id']);

        if ($appointment->medicalRecord()->exists() || ! in_array($appointment->status, ['Pending', 'Confirmed', 'Completed'])) {
            return back()->withInput()->withErrors(['appointment_id' => 'A record cannot be added to this appointment.']);
        }

        $record = DB::transaction(function () use ($data, $appointment) {
            // Re-use a soft-deleted record because appointment_id is unique
            $record = MedicalRecord::onlyTrashed()->where('appointment_id', $appointment->appointment_id)->first() ?? new MedicalRecord;
            $record->fill($data + ['author_doctor_id' => $appointment->doctor_id]);
            $record->deleted_at = null;
            $record->save();
            $appointment->update(['status' => 'Completed']);

            return $record;
        });

        return redirect()->route('records.show', $record)->with('success', 'Medical record saved.');
    }

    public function show(MedicalRecord $record)
    {
        $record->load(['appointment.patient', 'author', 'prescriptions']);

        return view('records.show', compact('record'));
    }

    public function edit(MedicalRecord $record)
    {
        return view('records.form', ['record' => $record, 'appointments' => collect()]);
    }

    public function update(Request $request, MedicalRecord $record)
    {
        $record->update($request->validate($this->rules()));

        return redirect()->route('records.show', $record)->with('success', 'Medical record updated.');
    }

    public function destroy(MedicalRecord $record)
    {
        $record->delete();

        return redirect()->route('records.index')->with('success', 'Medical record deleted.');
    }

    private function rules(): array
    {
        return [
            'diagnosis' => ['required', 'string', 'max:2000'],
            'treatment' => ['required', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
