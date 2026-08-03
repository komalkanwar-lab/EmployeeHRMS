<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckLogin {
    public function handle(Request $request, Closure $next): Response {
        if (!Auth::check()) {
            return redirect()
                ->route('login')
                ->with('error', 'Session Expired. Please log in again.');
        }

        // Session timeout (30 minute = 1800 seconds of inactivity)
        if (session()->has('last_activity')) {
            $lastActivity = session('last_activity');
            if ($lastActivity instanceof \DateTimeInterface) {
                $lastActivity = $lastActivity->getTimestamp();
            } elseif (!is_numeric($lastActivity)) {
                $lastActivity = strtotime((string)$lastActivity);
            }

            if (time() - $lastActivity >= 1800) {
                session()->flush();
                return redirect()
                    ->route('login')
                    ->with('error', 'Session Expired. Please log in again.');
            }
        }

        // Update last activity time
        session(['last_activity' => time()]);

        return $next($request)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
