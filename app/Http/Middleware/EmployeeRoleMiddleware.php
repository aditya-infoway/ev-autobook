<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class EmployeeRoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Employee login check
        if (!Session::has('employeeId')) {
            return redirect()->route('employee.login');
        }

        $roleId = Session::get('roleId');

        // ROLE ID → ROLE NAME MAP
        $map = [
            1 => 'super_admin',
            2 => 'sales_manager',
            3 => 'team_leader',
            4 => 'sales_executive',
            5 => 'telecaller',
            6 => 'accountant',
            7 => 'cashier',
            8 => 'vehicle_incharge',
            9 => 'accessories_manager',
            10 => 'rto',
            11 => 'hsrp',
            13 => 'mechanical',
            14 => 'advisor',
            15 => 'store_manager',
            16 => 'workshop_manager',
            17 => 'service_manager',
            18 => 'hr',
        ];

        // Invalid role OR not allowed
        if (!isset($map[$roleId]) || !in_array($map[$roleId], $roles)) {
            abort(403);
        }

        return $next($request);
    }
}
