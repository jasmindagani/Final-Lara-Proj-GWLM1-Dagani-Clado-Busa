<aside class="sidebar">
    <div class="sidebar-top"><x-logo /></div>
    <nav>
        <ul class="nav-list">
            @foreach ([
                ['dashboard', 'Dashboard', 'layout-dashboard', 'dashboard'],
                ['appointments.index', 'Appointments', 'calendar-days', 'appointments.*'],
                ['patients.index', 'Patients', 'users', 'patients.*'],
                ['records.index', 'Medical Records', 'clipboard-list', 'records.*'],
                ['specialties.index', 'Specialties', 'tag', 'specialties.*'],
                ['doctors.index', 'Doctors & Schedules', 'stethoscope', 'doctors.*'],
                ['reports.index', 'Reports', 'file-bar-chart', 'reports.*'],
            ] as [$route, $label, $icon, $match])
                @if (\Illuminate\Support\Facades\Route::has($route))
                    <li><a href="{{ route($route) }}" class="nav-link {{ request()->routeIs($match) ? 'active' : '' }}"><i data-lucide="{{ $icon }}" width="18" height="18"></i><span>{{ $label }}</span></a></li>
                @endif
            @endforeach
            @if (auth()->user()->isAdmin())
                <li><a href="{{ route('audit.index') }}" class="nav-link {{ request()->routeIs('audit.*') ? 'active' : '' }}"><i data-lucide="scroll-text" width="18" height="18"></i><span>Audit Logs</span></a></li>
            @endif
        </ul>
    </nav>
    <div class="sidebar-foot">
        <div class="protect"><i data-lucide="shield-check" width="18" height="18"></i><div><strong>Clinic data protected</strong><small>Sign-in required</small></div></div>
    </div>
</aside>
