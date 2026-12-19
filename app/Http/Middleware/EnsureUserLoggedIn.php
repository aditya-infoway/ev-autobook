<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class EnsureUserLoggedIn
{
    /**
     * Allow request only when session('companyId') is set and > 0.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Session::has('companyId') && intval(Session::get('companyId')) > 0) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json(['error' => 'Unauthorized. Please login first.'], 401);
        }

        return redirect()->route('signin.form')->withErrors(['Please login first.']);
    }
}
