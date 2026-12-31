<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\PolicyPreview;

class EmployeePolicyController extends Controller
{
    private function assigned()
    {
        $employee = session('employeeId');
        $company = session('company_id');
        abort_unless($employee && $company, 401);

        return DB::table('hr_policies as p')
            ->join('hr_policy_employees as a', 'a.policy_id', '=', 'p.id')
            ->join('hr_policy_categories as c', 'c.id', '=', 'p.category_id')
            ->where('a.employee_id', $employee)
            ->where('p.company_id', $company)->where('c.company_id', $company)
            ->select('p.id', 'p.title', 'p.created_at', 'p.path', 'c.name as category');
    }

    public function index()
    {
        $policies = $this->assigned()->latest('p.id')->get();
        $policyOnly = in_array((int) session('roleId'), [3, 5, 7, 9, 11], true);
        return response()->view('employee.policies', compact('policies', 'policyOnly'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function download(int $id)
    {
        $policy = $this->assigned()->where('p.id', $id)->firstOrFail();
        $disk = Storage::disk('local');
        abort_unless($disk->exists($policy->path), 404);
        $name = Str::slug($policy->title) ?: 'policy-'.$id;
        return $disk->download($policy->path, $name.'.'.pathinfo($policy->path, PATHINFO_EXTENSION),
            ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function preview(int $id)
    {
        $policy = $this->assigned()->where('p.id', $id)->firstOrFail();
        return PolicyPreview::show($policy, route('employee.policies.download', $id));
    }
}
