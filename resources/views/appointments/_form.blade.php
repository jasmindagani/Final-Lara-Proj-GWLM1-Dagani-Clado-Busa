<form method="POST" class="modal-form" data-booking data-url="{{ url('availability') }}" data-ignore="{{ $appointment->appointment_id ?? 0 }}"
      action="{{ $appointment->exists ? route('appointments.update', $appointment) : route('appointments.store') }}">
    @csrf
    @if ($appointment->exists) @method('PUT') @endif
    <input type="hidden" name="_form" value="book">
    <input type="hidden" name="scheduled_at" value="{{ old('scheduled_at', $appointment->scheduled_at?->format('Y-m-d\TH:i')) }}">
    <div class="modal-body">
        <div class="book-fields">
            <label class="field"><span>Department</span>
                <select name="department" class="input">
                    <option value="">All departments</option>
                    @foreach ($doctors->pluck('specialty.name')->unique()->sort() as $name)
                        <option @selected(old('department') === $name)>{{ $name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field"><span>Doctor *</span>
                <select name="doctor_id" class="input" required>
                    <option value="">Select doctor</option>
                    @foreach ($doctors as $d)
                        <option value="{{ $d->doctor_id }}" data-specialty="{{ $d->specialty->name }}" @selected(old('doctor_id', $appointment->doctor_id) == $d->doctor_id)>{{ $d->full_name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field"><span>Patient *</span>
                <select name="patient_id" class="input" required>
                    <option value="">Select patient</option>
                    @foreach ($patients as $p)
                        <option value="{{ $p->patient_id }}" @selected(old('patient_id', $appointment->patient_id) == $p->patient_id)>{{ $p->last_name }}, {{ $p->first_name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field"><span>Purpose of visit *</span>
                <select name="purpose" class="input">
                    @foreach (\App\Models\Appointment::PURPOSES as $purpose)
                        <option @selected(old('purpose', $appointment->purpose) === $purpose)>{{ $purpose }}</option>
                    @endforeach
                </select>
            </label>
            @if ($appointment->exists)
                <label class="field"><span>Status</span>
                    <select name="status" class="input">
                        @foreach (\App\Models\Appointment::STATUSES as $s)
                            <option @selected(old('status', $appointment->status) === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </label>
            @else
                <input type="hidden" name="status" value="Pending">
            @endif
        </div>
        @error('scheduled_at')<p class="notice notice-error">{{ $message }}</p>@enderror
        <div data-picker></div>
    </div>
    <div class="modal-foot">
        <a href="{{ route('appointments.index') }}" class="btn btn-ghost" data-close>Cancel</a>
        <button class="btn btn-primary">{{ $appointment->exists ? 'Save changes' : 'Confirm appointment' }}</button>
    </div>
</form>
