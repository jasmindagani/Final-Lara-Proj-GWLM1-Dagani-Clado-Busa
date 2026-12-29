<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CliniQ - Sign in</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/cliniq.css') }}">
</head>
<body>
<div class="login">
    <section class="login-hero">
        <x-logo />
        <div class="login-copy">
            <p class="eyebrow">Clinic care, connected</p>
            <h1>Better care begins with better records.</h1>
            <p>A calm, secure workspace for every appointment and every patient story.</p>
        </div>
        <div class="float-stack">
            <div class="float-card f1"><span class="mark mark-ok">&#10003;</span><div><strong>9:00 AM</strong><small>Slot available</small></div></div>
            <div class="float-card f2"><span class="mark mark-booked">&#128274;</span><div><strong>10:30 AM</strong><small>Booked</small></div></div>
            <div class="float-card f3"><span class="mark mark-off">&ndash;</span><div><strong>6:00 PM</strong><small>No office</small></div></div>
        </div>
        <x-pulse class="login-pulse" />
    </section>
    <section class="login-panel">
        <form method="POST" action="{{ route('login') }}" class="login-card">
            @csrf
            <x-logo />
            <p class="eyebrow">Welcome to CliniQ</p>
            <h2>Welcome back</h2>
            <p class="muted">Sign in to manage your clinic workspace.</p>
            @if (session('status'))<p class="notice notice-ok">{{ session('status') }}</p>@endif
            @if ($errors->any())<p class="notice notice-error">{{ $errors->first() }}</p>@endif
            <label class="field"><span>Email address</span><input class="input" type="email" name="email" value="{{ old('email') }}" required autofocus></label>
            <label class="field"><span>Password</span><input class="input" type="password" name="password" required></label>
            <div class="login-row">
                <label class="check"><input type="checkbox" name="remember"> Remember me</label>
                <a class="link" href="{{ route('password.request') }}">Forgot password?</a>
            </div>
            <button class="btn btn-primary btn-block">Sign in securely</button>
            <p class="muted center">Need access? <a class="link" href="{{ route('register') }}">Create a staff account</a></p>
        </form>
    </section>
</div>
</body>
</html>
