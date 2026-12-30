<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DoctorScheduleController extends Controller
{
    public function store(Request $request, Doctor $doctor)
    {
        $doctor->schedules()->create($this->validated($request, $doctor->doctor_id));

        return back()->with('success', 'Schedule added.');
    }

    public function update(Request $request, DoctorSchedule $schedule)
    {
        $schedule->update($this->validated($request, $schedule->doctor_id, $schedule->schedule_id));

        return back()->with('success', 'Schedule updated.');
    }

    public function destroy(DoctorSchedule $schedule)
    {
        $schedule->delete();

        return back()->with('success', 'Schedule removed.');
    }

    private function validated(Request $request, int $doctorId, ?int $ignore = null): array
    {
        $data = $request->validate([
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        $overlap = DoctorSchedule::where('doctor_id', $doctorId)->where('day_of_week', $data['day_of_week'])
            ->when($ignore, fn ($q) => $q->where('schedule_id', '!=', $ignore))
            ->get()
            ->contains(fn ($s) => $data['start_time'] < substr($s->end_time, 0, 5) && $data['end_time'] > substr($s->start_time, 0, 5));

        if ($overlap) {
            throw ValidationException::withMessages(['start_time' => 'This overlaps another schedule on the same day.']);
        }

        return $data;
    }
}
