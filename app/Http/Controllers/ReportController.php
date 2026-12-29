<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'status' => ['nullable', 'in:'.implode(',', Appointment::STATUSES)],
        ]);

        $appointments = Appointment::with(['patient', 'doctor'])
            ->when($filters['from'] ?? null, fn ($q, $v) => $q->whereDate('scheduled_at', '>=', $v))
            ->when($filters['to'] ?? null, fn ($q, $v) => $q->whereDate('scheduled_at', '<=', $v))
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->orderBy('scheduled_at')->get();

        $totals = $appointments->countBy('status');

        return view('reports.index', compact('appointments', 'filters', 'totals'));
    }

    public function audit()
    {
        $logs = AuditLog::with('actor')->orderByDesc('audit_log_id')->paginate(20);

        return view('reports.audit', compact('logs'));
    }
}
