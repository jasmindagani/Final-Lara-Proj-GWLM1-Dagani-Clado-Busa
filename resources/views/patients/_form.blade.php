<form method="POST" class="modal-form" enctype="multipart/form-data" action="{{ $patient->exists ? route('patients.update', $patient) : route('patients.store') }}">
    @csrf
    @if ($patient->exists) @method('PUT') @endif
    <input type="hidden" name="_form" value="patient">
    <div class="modal-body">
        <div class="photo-field" style="margin-bottom:14px">
            <div class="photo-preview">
                <video hidden playsinline muted></video>
                <img alt="Patient photo" @if ($patient->photo_path) src="{{ route('patients.photo', $patient) }}" @else hidden @endif>
            </div>
            <div class="photo-actions">
                <strong>Patient photo</strong>
                <small class="muted">Optional. JPG, PNG or WebP, up to 2 MB.</small>
                <div class="photo-btns">
                    <button type="button" class="btn btn-secondary btn-sm" data-upload>Upload photo</button>
                    <button type="button" class="btn btn-secondary btn-sm" data-camera>Take photo</button>
                    <button type="button" class="btn btn-primary btn-sm" data-snap hidden>Capture</button>
                </div>
                <input type="file" name="photo" class="sr-only" accept="image/jpeg,image/png,image/webp">
            </div>
        </div>
        <div class="form-grid">
            <x-field name="first_name" label="First name *" :value="$patient->first_name" maxlength="50" required />
            <x-field name="last_name" label="Last name *" :value="$patient->last_name" maxlength="50" required />
            <x-field name="date_of_birth" label="Date of birth *" type="date" :value="$patient->date_of_birth?->format('Y-m-d')" required />
            <label class="field"><span>Gender *</span>
                <select name="gender" class="input" required>
                    <option value="">Select gender</option>
                    @foreach (['Female', 'Male'] as $g)<option @selected(old('gender', $patient->gender) === $g)>{{ $g }}</option>@endforeach
                </select>
            </label>
        </div>
        <p class="muted">Age: <strong id="age">-</strong></p>
        <x-field name="phone" label="Phone number *" :value="$patient->phone" maxlength="20" placeholder="09xx xxx xxxx" required />
    </div>
    <div class="modal-foot">
        <a href="{{ route('patients.index') }}" class="btn btn-ghost" data-close>Cancel</a>
        <button class="btn btn-primary">{{ $patient->exists ? 'Save changes' : 'Create patient record' }}</button>
    </div>
</form>
@push('scripts')
    <script>
        const dob = document.getElementById('date_of_birth');
        function showAge() {
            if (!dob.value) return;
            const born = new Date(dob.value), now = new Date();
            let age = now.getFullYear() - born.getFullYear();
            if (now < new Date(now.getFullYear(), born.getMonth(), born.getDate())) age--;
            document.getElementById('age').textContent = age >= 0 ? age : '-';
        }
        dob.addEventListener('input', showAge);
        showAge();
    </script>
@endpush
