<x-app-layout>
    <x-slot name="header">{{ $record->exists ? 'Edit medical record' : 'Add medical record' }}</x-slot>

    <form method="POST" action="{{ $record->exists ? route('records.update', $record) : route('records.store') }}" class="card pad" style="max-width:640px">
        @csrf
        @if ($record->exists)
            @method('PUT')
        @else
            <label class="field">Appointment</label>
            <select name="appointment_id" class="input" required>
                <option value="">Select an appointment</option>
                @foreach ($appointments as $a)
                    <option value="{{ $a->appointment_id }}" @selected(old('appointment_id', $record->appointment_id) == $a->appointment_id)>
                        {{ $a->scheduled_at->format('M d, Y g:i A') }} - {{ $a->patient->full_name }} / {{ $a->doctor->full_name }}
                    </option>
                @endforeach
            </select>
        @endif
        <x-field name="diagnosis" label="Diagnosis" type="textarea" :value="$record->diagnosis" maxlength="2000" required />
        <x-field name="treatment" label="Treatment" type="textarea" :value="$record->treatment" maxlength="2000" required />
        <x-field name="notes" label="Notes (optional)" type="textarea" :value="$record->notes" maxlength="2000" />
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('records.index') }}" class="btn btn-ghost">Cancel</a>
    </form>
</x-app-layout>
