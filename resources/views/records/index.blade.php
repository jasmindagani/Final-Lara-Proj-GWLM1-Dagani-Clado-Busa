<x-app-layout>
    <x-head title="Medical records" eyebrow="PATIENT RECORDS" />

    <div class="card pad" style="overflow-x:auto">
        <div class="actions"><a href="{{ route('records.create') }}" class="btn btn-primary">Add record</a></div>
        <table class="data">
            <tr><th>Visit</th><th>Patient</th><th>Doctor</th><th>Diagnosis</th><th></th></tr>
            @forelse ($records as $record)
                <tr>
                    <td>{{ $record->appointment->scheduled_at->format('M d, Y') }}</td>
                    <td>{{ $record->appointment->patient->full_name }}</td>
                    <td>{{ $record->author->full_name }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($record->diagnosis, 50) }}</td>
                    <td class="actions">
                        <a class="link" href="{{ route('records.show', $record) }}">View</a>
                        <a class="link" href="{{ route('records.edit', $record) }}">Edit</a>
                        <x-delete :action="route('records.destroy', $record)" :label="'Record of '.$record->appointment->patient->full_name" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No records yet.</td></tr>
            @endforelse
        </table>
        <div >{{ $records->links() }}</div>
    </div>
</x-app-layout>
