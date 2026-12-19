<?php

namespace App\Http\Middleware;

use Closure;
use App\Helpers\DynamicCompanyDB;

class CompanyDBMiddleware
{
    public function handle($request, Closure $next)
    {
        // Check if either 'companyId' or 'company_id' exists in session
        if (session()->has('companyId') || session()->has('company_id')) {
            DynamicCompanyDB::connect();
        }

        return $next($request);
    }
}
