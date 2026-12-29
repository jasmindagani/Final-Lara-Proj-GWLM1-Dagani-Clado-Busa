<?php

namespace App\Providers;

use App\Models\RefreshSession;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        config(['app.timezone' => 'Asia/Manila']);
        date_default_timezone_set('Asia/Manila');
        Paginator::defaultView('pager');

        // Record each login in refresh_sessions and revoke it on logout
        Event::listen(function (Login $event) {
            $id = (string) Str::uuid();
            RefreshSession::create([
                'session_id' => $id,
                'user_id' => $event->user->getAuthIdentifier(),
                'refresh_token_hash' => hash('sha256', Str::random(64)),
                'expires_at' => now()->addMinutes((int) config('session.lifetime')),
            ]);
            session(['refresh_session_id' => $id]);
        });

        Event::listen(function (Logout $event) {
            if ($id = session('refresh_session_id')) {
                RefreshSession::where('session_id', $id)->update(['revoked_at' => now()]);
            }
        });
    }
}
