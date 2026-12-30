<x-app-layout>
    <x-head :title="'Appointment #'.$appointment->appointment_id" eyebrow="OPERATIONS" />
    <section class="card pad">
        <dl class="detail">
            <div><dt>Patient</dt><dd>{{ $appointment->patient->full_name }}</dd></div>
            <div><dt>Doctor</dt><dd>{{ $appointment->doctor->full_name }} ({{ $appointment->doctor->specialty->name }})</dd></div>
            <div><dt>When</dt><dd>{{ $appointment->scheduled_at->format('l, M d, Y g:i A') }}</dd></div>
            <div><dt>Purpose</dt><dd>{{ $appointment->purpose }}</dd></div>
            <div><dt>Status</dt><dd><x-badge :status="$appointment->status" /></dd></div>
        </dl>
        <div class="status-box actions">
            @if ($appointment->medicalRecord)
                <a class="btn btn-primary" href="{{ route('records.show', $appointment->medicalRecord) }}">View medical record</a>
            @elseif ($appointment->status !== 'Cancelled')
                <a class="btn btn-primary" href="{{ route('records.create', ['appointment_id' => $appointment->appointment_id]) }}">Add medical record</a>
            @endif
            <a class="btn btn-secondary" href="{{ route('appointments.edit', $appointment) }}">Edit</a>
            <x-delete :action="route('appointments.destroy', $appointment)" :label="'Appointment #'.$appointment->appointment_id" />
        </div>
    </section>
</x-app-layout>
