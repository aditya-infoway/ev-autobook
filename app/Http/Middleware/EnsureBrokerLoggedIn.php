<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBrokerLoggedIn
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('brokerId')) {
            return redirect()->route('broker.login');
        }

        return $next($request);
    }
}
