<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CliniQ - Clinic Appointment System</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/cliniq.css') }}?v={{ filemtime(public_path('css/cliniq.css')) }}">
</head>
<body>
<div class="shell">
    @include('layouts.navigation')
    <div class="main-col">
        <header class="topbar">
            <button type="button" class="icon-btn only-mobile" data-menu aria-label="Open navigation"><i data-lucide="menu"></i></button>
            <div class="clinic-id"><small>CLINIQ MEDICAL CENTER</small><strong>Butuan City Clinic</strong></div>
            <div class="topbar-right">
                <span class="chip chip-time"><i data-lucide="clock" width="14" height="14"></i><span></span></span>
                <span class="chip hide-mobile">{{ now()->format('l, F j') }}</span>
                <details class="profile">
                    <summary class="profile-btn">
                        <x-avatar :name="auth()->user()->name" size="sm" />
                        <span class="who hide-mobile"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role->name }}</small></span>
                    </summary>
                    <div class="menu">
                        <a href="{{ route('profile.edit') }}">My profile</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf <button>Sign out</button></form>
                    </div>
                </details>
            </div>
        </header>
        <main class="content">
            <div class="page">
                @isset($header)<x-head :title="$header" />@endisset
                @if ($errors->any())
                    <div class="notice notice-error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif
                {{ $slot }}
            </div>
        </main>
    </div>
</div>

<div class="toasts">
    @if (session('success'))<div class="toast toast-success"><span>{{ session('success') }}</span></div>@endif
    @if (session('error'))<div class="toast toast-error"><span>{{ session('error') }}</span></div>@endif
</div>

<dialog id="delete-modal" class="modal modal-md">
    <div class="modal-head"><h2>Delete this record?</h2></div>
    <form method="POST" id="delete-form" class="modal-form">
        @csrf @method('DELETE')
        <div class="modal-body"><p id="delete-label"></p></div>
        <div class="modal-foot"><button type="button" class="btn btn-ghost" data-close>Cancel</button><button class="btn btn-primary">Delete</button></div>
    </form>
</dialog>

<script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.min.js"></script>
@foreach (['cliniq', 'patients', 'booking'] as $script)
    @if (file_exists(public_path("js/$script.js")))
        <script src="{{ asset("js/$script.js") }}?v={{ filemtime(public_path("js/$script.js")) }}"></script>
    @endif
@endforeach
@stack('scripts')
</body>
</html>
