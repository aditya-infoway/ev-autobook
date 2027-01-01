<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class MobileTrackingController extends Controller
{
    private function staff()
    {
        abort_unless(str_contains(request()->userAgent() ?? '', 'EVAutoBookAndroid/1'), 404);
        $staff = DB::table('employee')->where([
            'companyId' => session('company_id'), 'delete' => 0, 'status' => 1,
        ]);
        abort_unless((clone $staff)->where('id', session('employeeId'))->exists(), 403);
        return $staff;
    }

    private function duty()
    {
        $this->staff();
        return DB::table('attendance')->where([
            'companyId' => session('company_id'), 'employeeId' => session('employeeId'),
            'employeeSource' => 'employee', 'date' => today()->toDateString(), 'delete' => 0,
        ])->whereNotNull('checkIn')->whereNull('checkOut');
    }

    public function status()
    {
        return response()->json([
            'shift' => (string) $this->duty()->value('id'), 'csrf' => csrf_token(),
        ])->header('Cache-Control', 'no-store');
    }

    public function record(Request $request)
    {
        $data = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'accuracy' => 'required|numeric|min:0|max:100000',
        ]);
        DB::transaction(function () use ($request, $data) {
            abort_unless($this->duty()->where('id', $request->integer('shift'))->lockForUpdate()->first(), 403);
            $owner = ['companyId' => session('company_id'), 'employeeId' => session('employeeId')];
            if (!DB::table('employee_locations')->where($owner)->where('captured_at', '>', now()->subMinutes(29))->exists()) {
                DB::table('employee_locations')->insert($owner + $data + ['captured_at' => now()]);
            }
        });
        return response()->json(['saved' => true]);
    }

    public function employees()
    {
        $code = DB::table('employeeregister')->select('employeeCode')
            ->whereColumn('employeeId', 'employee.id')->where('companyId', session('company_id'))
            ->where('employeeSource', 'employee')->where('delete', 0)->latest('id')->limit(1);
        return response()->json($this->staff()->select('id', 'name')->selectSub($code, 'code')
            ->orderBy('name')->get())->header('Cache-Control', 'no-store');
    }

    private function reminderKey(int $employee): string
    {
        return 'tracking-reminder:'.session('company_id').':'.$employee;
    }

    public function remind(int $id)
    {
        abort_unless($this->staff()->where('id', $id)->exists(), 404);
        if ($id === (int) session('employeeId')) {
            return response()->json(['queued' => false]);
        }
        // The receiving device checks its actual GPS and sharing state before notifying.
        $key = $this->reminderKey($id);
        $queued = Cache::add($key.':cooldown', true, now()->addMinutes(30));
        if ($queued) {
            Cache::put($key, true, now()->addHours(2));
        }
        return response()->json(['queued' => $queued]);
    }

    public function pendingReminder()
    {
        $this->staff();
        $key = $this->reminderKey((int) session('employeeId'));
        return response()->json(['requested' => (bool) Cache::pull($key)]);
    }

    public function history(int $id)
    {
        abort_unless($this->staff()->where('id', $id)->exists(), 404);
        $rows = DB::table('employee_locations')->where('companyId', session('company_id'))
            ->where('employeeId', $id)->where('captured_at', '>=', now()->subDays(30))
            ->latest('captured_at')->get(['latitude', 'longitude', 'accuracy', 'captured_at']);
        return response()->json($rows)->header('Cache-Control', 'no-store');
    }
}