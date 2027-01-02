<?php

namespace App\Http\Controllers\Employee\Hr;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\ExpenseClaim;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ExpenseRegisterController extends Controller
{
    public function index()
    {
        return view('employee.hr.expense_register');
    }

    public function data(Request $request)
    {
        $companyId = $this->companyId();
        $status = $request->input('status');

        $rows = DB::table('expenseclaim as ec')
            ->join('employee as e', 'e.id', '=', 'ec.employeeId')
            ->leftJoin('employeeregister as er', function ($join) {
                $join->on('er.employeeId', '=', 'ec.employeeId')
                    ->on('er.companyId', '=', 'ec.companyId')
                    ->where('er.delete', 0);
            })
            ->leftJoin('expensecategory as cat', function ($join) {
                $join->on('cat.id', '=', 'ec.expenseCategoryId')
                    ->on('cat.companyId', '=', 'ec.companyId')
                    ->where('cat.delete', 0);
            })
            // ->leftJoin('employeeregister as er', function ($join) {
            //     $join->on('er.employeeId', '=', 'ec.employeeId')
            //         ->on('er.companyId', '=', 'ec.companyId')
            //         ->where('er.delete', 0);
            // })
            ->where('ec.companyId', $companyId)
            ->where('ec.delete', 0)
            ->when(
                in_array($status, ['Paid', 'Unpaid'], true),
                fn($q) => $q->where('ec.status', $status)
            )
            ->orderByDesc('ec.id')
            ->select(
                'ec.id',
                'ec.employeeId',
                'ec.expenseName',
                'ec.expenseDate',
                'ec.expenseProof',
                'ec.description',
                'ec.status',
                'e.name as employeeName',
                'e.employeePhoto',
                'er.designation',
                'cat.categoryName'
            )
            ->get();

        $data = $rows->map(function ($r) {
            return [
                'id' => $r->id,
                'employeeId' => $r->employeeId,
                'employeeName' => $r->employeeName ?? '-',
                'employeePhoto' => $r->employeePhoto,
                'designation' => $r->designation ?? '-',
                'categoryName' => $r->categoryName ?? '-',
                'expenseName' => $r->expenseName ?? '-',
                'expenseDate' => $r->expenseDate
                    ? Carbon::parse($r->expenseDate)->format('d-m-Y')
                    : '-',
                'expenseProof' => $r->expenseProof,
                'description' => $r->description ?? '-',
                'status' => $r->status,
            ];
        });

        return response()->json([
            'data' => $data,
        ]);
    }

    // Update Paid / Unpaid status
    public function action(Request $request, $id)
    {
        $companyId = $this->companyId();

        $input = $request->validate([
            'status' => 'required|in:Paid,Unpaid',
        ]);

        DB::transaction(function () use ($id, $companyId, $input) {
            $claim = ExpenseClaim::where('companyId', $companyId)
                ->where('delete', 0)
                ->where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            $claim->update([
                'status' => $input['status'],
            ]);
        });

        return response()->json([
            'success' => 'Expense status updated successfully.',
        ]);
    }

    public function proof($id)
    {
        $companyId = $this->companyId();

        $claim = ExpenseClaim::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->firstOrFail();

        $disk = Storage::disk('local');

        abort_unless(
            $claim->expenseProof &&
                $disk->exists($claim->expenseProof),
            404,
            'Expense proof not found.'
        );

        return $disk->response($claim->expenseProof);
    }

    private function companyId()
    {
        $companyId = Session::get('company_id');

        abort_unless($companyId && Session::get('employeeId'), 401);

        return $companyId;
    }
}
