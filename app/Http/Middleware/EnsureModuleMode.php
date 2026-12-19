<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureModuleMode
{
    public function handle(Request $request, Closure $next, $mode)
    {
        // session missing → force login
        if (! session()->has('app_mode')) {
            return redirect()->route('signin.form');
        }

        // wrong mode access
        if (session('app_mode') !== $mode) {
            return redirect()->to(
                session('app_mode') === 'workshop'
                    ? route('workshop.dashboard')
                    : route('dashboard')
            );
        }

        return $next($request);
    }
}
