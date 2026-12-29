<x-app-layout>
    <x-head title="Appointment report" eyebrow="REPORTS" />

    <form method="GET" class="no-print card toolbar">
        <div><label class="field">From</label><input type="date" name="from" id="from" value="{{ $filters['from'] ?? '' }}" class="input"></div>
        <div><label class="field">To</label><input type="date" name="to" id="to" value="{{ $filters['to'] ?? '' }}" class="input"></div>
        <div>
            <label class="field">Status</label>
            <select name="status" class="input">
                <option value="">All</option>
                @foreach (\App\Models\Appointment::STATUSES as $s)
                    <option @selected(($filters['status'] ?? '') === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">Filter</button>
        <button type="button" class="btn btn-ghost" id="this-month">This month</button>
        <button type="button" class="btn btn-ghost" onclick="window.print()">Print</button>
    </form>

    <div class="card pad">
        <p class="muted">
            Period: {{ $filters['from'] ?? 'start' }} to {{ $filters['to'] ?? 'latest' }} |
            Total: {{ $appointments->count() }}
            @foreach ($totals as $status => $count) | {{ $status }}: {{ $count }} @endforeach
        </p>
        <table class="data">
            <tr><th>When</th><th>Patient</th><th>Doctor</th><th>Status</th></tr>
            @forelse ($appointments as $a)
                <tr>
                    <td>{{ $a->scheduled_at->format('M d, Y g:i A') }}</td>
                    <td>{{ $a->patient->full_name }}</td>
                    <td>{{ $a->doctor->full_name }}</td>
                    <td>{{ $a->status }}</td>
                </tr>
            @empty
                <tr><td colspan="4">No appointments match.</td></tr>
            @endforelse
        </table>
    </div>

    @push('scripts')
        <script>
            document.getElementById('this-month').addEventListener('click', function () {
                const now = new Date(), pad = n => String(n).padStart(2, '0');
                const month = now.getFullYear() + '-' + pad(now.getMonth() + 1);
                document.getElementById('from').value = month + '-01';
                document.getElementById('to').value = month + '-' + new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate();
                this.form.submit();
            });
        </script>
    @endpush
</x-app-layout>
