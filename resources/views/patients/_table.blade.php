<div class="table-wrap">
    <table class="data">
        <thead><tr><th>Patient</th><th>Age</th><th>Gender</th><th>Phone</th><th></th></tr></thead>
        <tbody>
        @forelse ($patients as $patient)
            <tr>
                <td><span class="person"><x-avatar :name="$patient->full_name" :patient="$patient" size="sm" />{{ $patient->full_name }}</span></td>
                <td>{{ $patient->date_of_birth->age }}</td>
                <td>{{ $patient->gender ?? '-' }}</td>
                <td>{{ $patient->phone ?? '-' }}</td>
                <td><div class="actions">
                    <a class="btn btn-secondary btn-sm" href="{{ route('patients.show', $patient) }}">View record</a>
                    <a class="btn btn-ghost btn-sm" href="{{ route('patients.edit', $patient) }}">Edit</a>
                    <x-delete :action="route('patients.destroy', $patient)" :label="$patient->full_name" />
                </div></td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty">No patients found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $patients->links() }}
