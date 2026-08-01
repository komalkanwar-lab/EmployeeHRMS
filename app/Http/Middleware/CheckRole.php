<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole {
    public function handle(Request $request, Closure $next, ...$roles) {
        if (!session()->has('role')) {
            return redirect()->route('login');
        }

        if (!in_array(session('role'), $roles)) {
            return redirect()->route('dashboard')
                ->with('error', 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}
