<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCompanySelected
{
     /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Routes that don't require company selection
        $excludedRoutes = [
            'select-company',
            'select-year',
            'create-company',
            'company.store',
            'edit-company',
            'update-company',
        ];

        // Skip check for excluded routes
        if (in_array($request->route()->getName(), $excludedRoutes)) {
            return $next($request);
        }

        // Check if companyyearId exists in session
        if (!session()->has('companyyearId')) {
            return redirect()->route('select-company')->with('error', 'Please select a company first.');
        }

        return $next($request);
    }
}
