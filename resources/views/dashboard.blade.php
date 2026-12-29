<x-app-layout>
    <x-head :title="'Welcome, '.auth()->user()->name" :subtitle="'Here is what is happening at CliniQ today.'" guide="A summary of today's visits, patients, doctors and recent activity.">
        <a class="btn btn-primary" href="{{ route('appointments.create') }}">+ New appointment</a>
    </x-head>

    <div class="stat-grid">
        @foreach ($cards as [$label, $value, $tone, $icon])
            <div class="stat tone-{{ $tone }}">
                <span class="stat-icon"><i data-lucide="{{ $icon }}"></i></span>
                <span class="stat-value">{{ $value }}</span>
                <span class="stat-label">{{ $label }}</span>
            </div>
        @endforeach
    </div>

    <div class="dash-grid">
        <section class="card">
            <div class="card-head"><div><h2>Today's schedule</h2><p class="muted">Every visit for today, with its current status.</p></div><a class="link" href="{{ route('appointments.index') }}">View all</a></div>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Time</th><th>Patient</th><th>Doctor</th><th>Specialty</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($todays as $a)
                        <tr>
                            <td>{{ $a->scheduled_at->format('g:i A') }}</td>
                            <td><span class="person"><x-avatar :name="$a->patient->full_name" :patient="$a->patient" size="sm" />{{ $a->patient->full_name }}</span></td>
                            <td>{{ $a->doctor->full_name }}</td>
                            <td>{{ $a->doctor->specialty->name }}</td>
                            <td><x-badge :status="$a->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">No visits today.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        <section class="card pulse">
            <div class="ring-wrap">
                <svg class="ring" viewBox="0 0 120 120"><circle class="ring-bg" cx="60" cy="60" r="50" /><circle class="ring-fg" cx="60" cy="60" r="50" stroke-dasharray="{{ round($pulse * 3.1416, 1) }} 400" transform="rotate(-90 60 60)" /><text x="60" y="69" text-anchor="middle">{{ $pulse }}%</text></svg>
            </div>
            <p class="eyebrow">Clinic pulse</p>
            <p class="muted">of this month's visits are not cancelled</p>
        </section>
    </div>

    <div class="charts">
        <section class="card pad"><h2>Appointments per month</h2><canvas id="monthChart"></canvas></section>
        <section class="card pad"><h2>Appointments by status</h2><canvas id="statusChart"></canvas></section>
    </div>

    <div id="chart-data" data-months="{{ $byMonth->toJson() }}" data-status="{{ $byStatus->toJson() }}"></div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
        <script>
            const data = document.getElementById('chart-data').dataset;
            const months = JSON.parse(data.months), statuses = JSON.parse(data.status);
            Chart.defaults.color = 'rgba(236,244,241,.72)';
            Chart.defaults.borderColor = 'rgba(255,255,255,.12)';
            new Chart(document.getElementById('monthChart'), {
                type: 'bar',
                data: { labels: Object.keys(months), datasets: [{ label: 'Appointments', data: Object.values(months), backgroundColor: '#6FD39A', borderRadius: 8 }] },
                options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
            });
            new Chart(document.getElementById('statusChart'), {
                type: 'doughnut',
                data: { labels: Object.keys(statuses), datasets: [{ data: Object.values(statuses), backgroundColor: ['#F2B84B', '#6FD39A', '#52B8D6', '#ED5139'], borderWidth: 0 }] }
            });
        </script>
    @endpush
</x-app-layout>
