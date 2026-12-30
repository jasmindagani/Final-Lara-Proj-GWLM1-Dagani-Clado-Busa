<x-app-layout>
    <x-head title="Appointment scheduler" eyebrow="OPERATIONS" subtitle="Pick any date on the calendar to see and manage its visits." guide="Choose a date, search or filter the visits, and change a status directly in the table.">
        <button type="button" class="btn btn-primary" data-open="book-dialog">+ New appointment</button>
    </x-head>

    <div class="appt-grid">
        <div data-board data-counts="{{ $counts->toJson() }}" data-selected="{{ $date }}" data-today="{{ today()->toDateString() }}"></div>
        <section class="card">
            <div class="card-head"><div><h2>{{ \Illuminate\Support\Carbon::parse($date)->format('l, F j') }}</h2><p class="muted">{{ $appointments->count() }} visit(s)</p></div></div>
            <form method="GET" class="toolbar">
                <input type="hidden" name="date" value="{{ $date }}">
                <label class="search"><i data-lucide="search" width="16" height="16"></i><input name="search" value="{{ $search }}" placeholder="Search patient or doctor..."></label>
                <select name="status" class="input input-sm" onchange="this.form.submit()">
                    <option value="">Status: All</option>
                    @foreach (\App\Models\Appointment::STATUSES as $s)
                        <option @selected($status === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </form>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Time</th><th>Patient</th><th>Doctor</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                    @forelse ($appointments as $a)
                        <tr>
                            <td>{{ $a->scheduled_at->format('g:i A') }}</td>
                            <td><span class="person"><x-avatar :name="$a->patient->full_name" :patient="$a->patient" size="sm" />{{ $a->patient->full_name }}</span></td>
                            <td>{{ $a->doctor->full_name }}<br><span class="muted">{{ $a->doctor->specialty->name }}</span></td>
                            <td><x-badge :status="$a->status" /></td>
                            <td>
                                <form method="POST" action="{{ route('appointments.status', $a) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <select name="status" class="input input-sm" onchange="this.form.submit()">
                                        @foreach (\App\Models\Appointment::STATUSES as $s)
                                            <option @selected($a->status === $s)>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                </form>
                                <div class="inline">
                                    <a class="link" href="{{ route('appointments.show', $a) }}">View</a>
                                    <a class="link" href="{{ route('appointments.edit', $a) }}">Edit</a>
                                    <x-delete :action="route('appointments.destroy', $a)" :label="$a->patient->full_name.' - '.$a->scheduled_at->format('M d g:i A')" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">No appointments for this date.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <dialog id="book-dialog" class="modal modal-xl" @if (old('_form') === 'book' && $errors->any()) data-autoopen @endif>
        <header class="modal-head">
            <div><p class="eyebrow">CliniQ workspace</p><h2>Book an appointment</h2><p class="muted">Pick the doctor, then choose a day and time marked as available.</p></div>
            <button type="button" class="icon-btn" data-close aria-label="Close">&times;</button>
        </header>
        @include('appointments._form')
    </dialog>
</x-app-layout>
