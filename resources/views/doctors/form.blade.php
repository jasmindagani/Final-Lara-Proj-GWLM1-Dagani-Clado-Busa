<x-app-layout>
    <x-slot name="header">{{ $doctor->exists ? 'Edit doctor' : 'Add doctor' }}</x-slot>

    <form method="POST" action="{{ $doctor->exists ? route('doctors.update', $doctor) : route('doctors.store') }}" class="card pad" style="max-width:560px">
        @csrf
        @if ($doctor->exists) @method('PUT') @endif
        <x-field name="first_name" label="First name" :value="$doctor->first_name" maxlength="50" required />
        <x-field name="last_name" label="Last name" :value="$doctor->last_name" maxlength="50" required />

        <label class="field">Specialty</label>
        <select name="specialty_id" class="input" required>
            <option value="">Select a specialty</option>
            @foreach ($specialties as $s)
                <option value="{{ $s->specialty_id }}" @selected(old('specialty_id', $doctor->specialty_id) == $s->specialty_id)>{{ $s->name }}</option>
            @endforeach
        </select>

        <x-field name="license_number" label="License number" :value="$doctor->license_number" maxlength="50" required />

        @unless ($doctor->exists)
            <x-field name="email" label="Login email" type="email" required />
            <x-field name="password" label="Temporary password (8+ characters)" type="password" minlength="8" required />
        @endunless

        <label class="field">Status</label>
        <select name="is_active" class="input">
            <option value="1" @selected(old('is_active', (int) $doctor->is_active) == 1)>Active</option>
            <option value="0" @selected(old('is_active', (int) $doctor->is_active) == 0)>Inactive</option>
        </select>

        <button class="btn btn-primary">Save</button>
        <a href="{{ route('doctors.index') }}" class="btn btn-ghost">Cancel</a>
    </form>
</x-app-layout>
