<x-app-layout>
    <x-head :title="$patient->full_name" eyebrow="PATIENT RECORDS">
        <a class="btn btn-primary" href="{{ route('appointments.create', ['patient_id' => $patient->patient_id]) }}">Book appointment</a>
    </x-head>
    <section class="card pad">
        <div class="patient-strip">
            <x-avatar :name="$patient->full_name" :patient="$patient" size="xl" />
            <div><strong>{{ $patient->full_name }}</strong><span class="muted">{{ $patient->date_of_birth->format('M d, Y') }} ({{ $patient->date_of_birth->age }} years old)</span><span class="muted">{{ $patient->gender }} | {{ $patient->phone }}</span></div>
        </div>
        <div class="actions"><a class="btn btn-secondary" href="{{ route('patients.edit', $patient) }}">Edit</a><x-delete :action="route('patients.destroy', $patient)" :label="$patient->full_name" /></div>
    </section>
    <section class="card">
        <div class="card-head"><h2>Appointment history</h2></div>
        <div class="table-wrap"><table class="data"><tbody>
            @forelse ($patient->appointments as $a)
                <tr><td><a class="link" href="{{ route('appointments.show', $a) }}">{{ $a->scheduled_at->format('M d, Y g:i A') }}</a></td><td>{{ $a->doctor->full_name }}</td><td>{{ $a->purpose }}</td><td><x-badge :status="$a->status" /></td></tr>
            @empty
                <tr><td class="empty">No appointments yet.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>
</x-app-layout>
