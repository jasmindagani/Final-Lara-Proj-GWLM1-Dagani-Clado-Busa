<x-app-layout>
    <x-slot name="header">Medical record: {{ $record->appointment->patient->full_name }}</x-slot>

    <div class="card pad">
        <p class="muted">{{ $record->appointment->scheduled_at->format('M d, Y') }} by {{ $record->author->full_name }}</p>
        <p class="mt-2"><strong>Diagnosis:</strong> {{ $record->diagnosis }}</p>
        <p><strong>Treatment:</strong> {{ $record->treatment }}</p>
        <p><strong>Notes:</strong> {{ $record->notes ?: '-' }}</p>
        <div class="no-print inline">
            <button class="btn btn-primary" onclick="window.print()">Print</button>
            <a class="btn btn-ghost" href="{{ route('records.edit', $record) }}">Edit</a>
            <x-delete :action="route('records.destroy', $record)" label="This medical record" />
        </div>
    </div>

    <div class="card pad">
        <h2>Prescriptions</h2>
        @forelse ($record->prescriptions as $p)
            <div class="inline">
                <form method="POST" action="{{ route('prescriptions.update', $p) }}" class="inline">
                    @csrf @method('PUT')
                    <input name="medication_name" value="{{ $p->medication_name }}" class="input" required>
                    <input name="dosage" value="{{ $p->dosage }}" class="input" required>
                    <input name="instructions" value="{{ $p->instructions }}" class="input">
                    <button class="no-print btn btn-ghost">Update</button>
                </form>
                <span class="no-print"><x-delete :action="route('prescriptions.destroy', $p)" :label="$p->medication_name" /></span>
            </div>
        @empty
            <p>No prescriptions.</p>
        @endforelse

        <form method="POST" action="{{ route('prescriptions.store', $record) }}" class="no-print inline">
            @csrf
            <input name="medication_name" class="input" placeholder="Medication" maxlength="100" required>
            <input name="dosage" class="input" placeholder="Dosage" maxlength="100" required>
            <input name="instructions" class="input" placeholder="Instructions" maxlength="500">
            <button class="btn btn-primary">Add prescription</button>
        </form>
    </div>
</x-app-layout>
