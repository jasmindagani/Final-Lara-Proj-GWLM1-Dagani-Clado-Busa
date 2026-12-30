<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    private const SLOT_MINUTES = 30;

    public function index(Request $request)
    {
        $filters = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'status' => ['nullable', Rule::in(Appointment::STATUSES)],
            'search' => ['nullable', 'string', 'max:50'],
        ]);
        $date = $filters['date'] ?? today()->toDateString();
        $status = $filters['status'] ?? null;
        $search = trim($filters['search'] ?? '');

        $appointments = Appointment::with(['patient', 'doctor.specialty'])
            ->whereDate('scheduled_at', $date)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->whereHas('patient', fn ($p) => $p->whereLike('first_name', "%{$search}%")->orWhereLike('last_name', "%{$search}%"))
                ->orWhereHas('doctor', fn ($d) => $d->whereLike('first_name', "%{$search}%")->orWhereLike('last_name', "%{$search}%"))))
            ->orderBy('scheduled_at')->get();

        $counts = Appointment::where('status', '!=', 'Cancelled')->pluck('scheduled_at')
            ->countBy(fn ($at) => $at->format('Y-m-d'));

        return view('appointments.index', compact('appointments', 'counts', 'date', 'status', 'search') + $this->formData(new Appointment));
    }

    // Calendar and time slots of one doctor for the next 90 days
    public function availability(Request $request, Doctor $doctor)
    {
        $schedules = $doctor->schedules()->get();
        $booked = $doctor->appointments()->whereIn('status', Appointment::ACTIVE)
            ->where('scheduled_at', '>=', today())
            ->when($request->integer('ignore'), fn ($q, $id) => $q->where('appointment_id', '!=', $id))
            ->get()->groupBy(fn ($a) => $a->scheduled_at->format('Y-m-d'));

        $first = min('08:00', substr($schedules->min('start_time') ?? '08:00', 0, 5));
        $last = max('19:00', substr($schedules->max('end_time') ?? '19:00', 0, 5));
        $days = [];

        for ($i = 0; $i <= 90; $i++) {
            $day = today()->addDays($i);
            $key = $day->format('Y-m-d');
            $hours = $doctor->is_active ? $schedules->where('day_of_week', $day->dayOfWeek) : collect();
            $slots = [];

            for ($at = $day->copy()->setTimeFromTimeString($first); $at->format('H:i') < $last && $at->isSameDay($day); $at->addMinutes(self::SLOT_MINUTES)) {
                $time = $at->format('H:i');
                $open = $hours->contains(fn ($s) => $time >= substr($s->start_time, 0, 5) && $time < substr($s->end_time, 0, 5));
                $taken = ($booked[$key] ?? collect())->contains(fn ($a) => abs($a->scheduled_at->getTimestamp() - $at->getTimestamp()) < self::SLOT_MINUTES * 60);
                $slots[] = [$time, ! $open ? 'off' : ($taken ? 'booked' : ($at->isPast() ? 'past' : 'free'))];
            }

            $status = $hours->isEmpty() ? 'closed' : (collect($slots)->contains(fn ($s) => $s[1] === 'free') ? 'available' : 'full');
            $days[$key] = ['status' => $status, 'slots' => $slots];
        }

        return response()->json(['today' => today()->format('Y-m-d'), 'days' => $days]);
    }

    // Quick status change from the scheduler table
    public function status(Request $request, Appointment $appointment)
    {
        $data = $request->validate(['status' => ['required', Rule::in(Appointment::STATUSES)]]);

        if (in_array($data['status'], Appointment::ACTIVE) && ! in_array($appointment->status, Appointment::ACTIVE)) {
            $request->merge([
                'patient_id' => $appointment->patient_id, 'doctor_id' => $appointment->doctor_id,
                'purpose' => $appointment->purpose, 'scheduled_at' => $appointment->scheduled_at->format('Y-m-d H:i'),
            ]);
            $this->validated($request, $appointment);
        }
        $appointment->update($data);

        return back()->with('success', 'Status updated.');
    }

    public function create(Request $request)
    {
        return $this->form(new Appointment(['patient_id' => $request->query('patient_id'), 'status' => 'Pending']));
    }

    public function store(Request $request)
    {
        $appointment = Appointment::create($this->validated($request));

        return redirect()->route('appointments.show', $appointment)->with('success', 'Appointment booked.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor.specialty', 'medicalRecord']);

        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        return $this->form($appointment);
    }

    public function update(Request $request, Appointment $appointment)
    {
        $appointment->update($this->validated($request, $appointment));

        return redirect()->route('appointments.show', $appointment)->with('success', 'Appointment updated.');
    }

    public function destroy(Appointment $appointment)
    {
        if ($appointment->medicalRecord()->withTrashed()->exists()) {
            return back()->with('error', 'This appointment has a medical record and cannot be deleted.');
        }
        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', 'Appointment deleted.');
    }

    private function form(Appointment $appointment)
    {
        return view('appointments.form', $this->formData($appointment));
    }

    private function formData(Appointment $appointment): array
    {
        return [
            'appointment' => $appointment,
            'patients' => Patient::orderBy('last_name')->get(),
            'doctors' => Doctor::with('specialty')
                ->where(fn ($q) => $q->where('is_active', true)->orWhere('doctor_id', $appointment->doctor_id))
                ->orderBy('last_name')->get(),
        ];
    }

    private function validated(Request $request, ?Appointment $current = null): array
    {
        $data = $request->validate([
            'patient_id' => ['required', Rule::exists('patients', 'patient_id')->whereNull('deleted_at')],
            'doctor_id' => ['required', 'exists:doctors,doctor_id'],
            'scheduled_at' => ['required', 'date'],
            'status' => [$request->isMethod('patch') ? 'nullable' : 'required', Rule::in(Appointment::STATUSES)],
            'purpose' => ['required', Rule::in(Appointment::PURPOSES)],
        ]);

        // Schedule rules apply when an active appointment is new, moved or re-opened
        $data['status'] ??= 'Pending';
        if (! in_array($data['status'], Appointment::ACTIVE)) {
            return $data;
        }
        if ($current && ! $request->isMethod('patch') && in_array($current->status, Appointment::ACTIVE)
            && $current->scheduled_at->equalTo(Carbon::parse($data['scheduled_at']))
            && $current->doctor_id == $data['doctor_id'] && $current->patient_id == $data['patient_id']) {
            return $data;
        }

        $at = Carbon::parse($data['scheduled_at']);
        $fail = fn (string $message) => throw ValidationException::withMessages(['scheduled_at' => $message]);

        if ($at->isPast()) {
            $fail('An upcoming appointment must be in the future.');
        }

        $doctor = Doctor::find($data['doctor_id']);
        if (! $doctor->is_active) {
            $fail('That doctor is not active.');
        }

        $fits = $doctor->schedules()->where('day_of_week', $at->dayOfWeek)->get()->contains(
            fn ($s) => $at->format('H:i') >= substr($s->start_time, 0, 5)
                && $at->format('H:i') < substr($s->end_time, 0, 5)
        );
        if (! $fits) {
            $fail('The doctor has no schedule at that day and time.');
        }

        $clash = Appointment::whereIn('status', Appointment::ACTIVE)
            ->where(fn ($q) => $q->where('doctor_id', $data['doctor_id'])->orWhere('patient_id', $data['patient_id']))
            ->where('scheduled_at', '>', $at->copy()->subMinutes(self::SLOT_MINUTES))
            ->where('scheduled_at', '<', $at->copy()->addMinutes(self::SLOT_MINUTES))
            ->when($current, fn ($q) => $q->where('appointment_id', '!=', $current->appointment_id))
            ->exists();
        if ($clash) {
            $fail('The doctor or patient already has an appointment within 30 minutes of that time.');
        }

        $data['scheduled_at'] = $at;

        return $data;
    }
}
