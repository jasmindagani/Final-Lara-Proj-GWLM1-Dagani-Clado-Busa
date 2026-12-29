<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Doctor;
use App\Models\Patient;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $cards = [
            ['Appointments today', Appointment::whereDate('scheduled_at', today())->count(), 'coral', 'calendar-days'],
            ['Registered patients', Patient::count(), 'mint', 'users'],
            ['Doctors on duty', Doctor::where('is_active', true)->whereHas('schedules', fn ($q) => $q->where('day_of_week', today()->dayOfWeek))->count(), 'gold', 'stethoscope'],
            ['Audit activities', AuditLog::count(), 'sky', 'scroll-text'],
        ];

        $month = Appointment::whereBetween('scheduled_at', [now()->startOfMonth(), now()->endOfMonth()])->get();
        $pulse = $month->isEmpty() ? 100 : (int) round($month->where('status', '!=', 'Cancelled')->count() / $month->count() * 100);

        $todays = Appointment::with(['patient', 'doctor.specialty'])->whereDate('scheduled_at', today())->orderBy('scheduled_at')->get();

        $byStatus = collect(Appointment::STATUSES)
            ->mapWithKeys(fn ($s) => [$s => Appointment::where('status', $s)->count()]);

        $byMonth = collect(range(5, 0))->mapWithKeys(function ($i) {
            $month = now()->startOfMonth()->subMonths($i);

            return [$month->format('M Y') => Appointment::whereBetween('scheduled_at', [$month, $month->copy()->endOfMonth()])->count()];
        });

        return view('dashboard', compact('cards', 'byStatus', 'byMonth', 'todays', 'pulse'));
    }
}
