<x-app-layout>
    <x-slot name="header">{{ $doctor->full_name }}</x-slot>

    <div class="card pad">
        <p>Specialty: {{ $doctor->specialty->name }}</p>
        <p>License: {{ $doctor->license_number }}</p>
        <p>Login: {{ $doctor->user->email }}</p>
        <p>Status: {{ $doctor->is_active ? 'Active' : 'Inactive' }}</p>
        <div class="inline">
            <a class="btn btn-ghost" href="{{ route('doctors.edit', $doctor) }}">Edit</a>
            <x-delete :action="route('doctors.destroy', $doctor)" :label="$doctor->full_name" />
        </div>
    </div>

    <div class="card pad">
        <h2>Weekly schedule</h2>
        @forelse ($doctor->schedules as $schedule)
            <div class="inline">
                <form method="POST" action="{{ route('schedules.update', $schedule) }}" class="inline">
                    @csrf @method('PUT')
                    <select name="day_of_week" class="input">
                        @foreach (\App\Models\DoctorSchedule::DAYS as $i => $day)
                            <option value="{{ $i }}" @selected($schedule->day_of_week == $i)>{{ $day }}</option>
                        @endforeach
                    </select>
                    <input type="time" name="start_time" value="{{ substr($schedule->start_time, 0, 5) }}" class="input" required>
                    <input type="time" name="end_time" value="{{ substr($schedule->end_time, 0, 5) }}" class="input" required>
                    <button class="btn btn-ghost">Update</button>
                </form>
                <x-delete :action="route('schedules.destroy', $schedule)" :label="$schedule->label" />
            </div>
        @empty
            <p class="mb-2">No schedule yet.</p>
        @endforelse

        <form method="POST" action="{{ route('schedules.store', $doctor) }}" class="inline">
            @csrf
            <select name="day_of_week" class="input">
                @foreach (\App\Models\DoctorSchedule::DAYS as $i => $day)
                    <option value="{{ $i }}">{{ $day }}</option>
                @endforeach
            </select>
            <input type="time" name="start_time" class="input" required>
            <input type="time" name="end_time" class="input" required>
            <button class="btn btn-primary">Add schedule</button>
        </form>
    </div>
</x-app-layout>
