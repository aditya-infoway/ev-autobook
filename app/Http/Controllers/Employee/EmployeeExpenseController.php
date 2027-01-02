<?php

namespace App\Http\Controllers\Employee;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Models\Employee;
use App\Models\ExpenseCategory;
use App\Models\ExpenseClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class EmployeeExpenseController extends Controller
{
    public function index()
    {
        $this->auth();

        return view('employee.employee_expense_claim');
    }

    public function data()
    {
        [$companyId, $employeeId] = $this->auth();

        $categories = ExpenseCategory::where('companyId', $companyId)
            ->where('status', 1)
            ->where('delete', 0)
            ->orderBy('categoryName')
            ->get(['id', 'categoryName']);

        $claims = DB::table('expenseclaim as ec')
            ->leftJoin('expensecategory as cat', 'cat.id', '=', 'ec.expenseCategoryId')
            ->where('ec.companyId', $companyId)
            ->where('ec.employeeId', $employeeId)
            ->where('ec.delete', 0)
            ->orderByDesc('ec.id')
            ->select(
                'ec.id',
                'ec.expenseName',
                'ec.expenseDate',
                'ec.expenseProof',
                'ec.description',
                'ec.status',
                'cat.categoryName'
            )
            ->get()
            ->map(fn($claim) => [
                'id' => $claim->id,
                'expenseName' => $claim->expenseName,
                'categoryName' => $claim->categoryName ?? '-',
                'expenseDate' => $claim->expenseDate
                    ? Carbon::parse($claim->expenseDate)->format('d-m-Y')
                    : '-',
                'expenseProof' => $claim->expenseProof,
                'description' => $claim->description,
                'status' => $claim->status,
            ]);

        return response()->json([
            'categories' => $categories,
            'claims' => $claims,
        ]);
    }

    public function store(Request $request)
    {
        [$companyId, $employeeId] = $this->auth();

        $input = $request->validate([
            'expenseCategoryId' => 'required|integer',
            'expenseName' => 'required|string|max:150',
            'expenseDate' => 'required|date_format:d-m-Y',
            'expenseProof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'description' => [
                'bail',
                'required',
                'string',
                'max:2000',
                'not_regex:/^\s*$/',
            ],
        ], [
            'expenseCategoryId.required' => 'Please select expense category.',
            'expenseName.required' => 'Please enter expense name.',
            'expenseDate.required' => 'Please select expense date.',
            'expenseDate.date_format' => 'Please select a valid expense date.',
            'expenseProof.required' => 'Please upload expense proof.',
            'expenseProof.mimes' => 'Expense proof must be JPG, PNG or PDF.',
            'expenseProof.max' => 'Expense proof cannot exceed 5 MB.',
            'description.required' => 'Please enter expense description.',
            'description.not_regex' => 'Description cannot contain only spaces.',
        ]);

        // Convert date from d-m-Y to Y-m-d for MySQL
        $expenseDate = Carbon::createFromFormat(
            'd-m-Y',
            $input['expenseDate']
        )->format('Y-m-d');

        $category = ExpenseCategory::where('id', $input['expenseCategoryId'])
            ->where('companyId', $companyId)
            ->where('status', 1)
            ->where('delete', 0)
            ->firstOrFail();

        $proofPath = $request->file('expenseProof')
            ->store("expense-proofs/$companyId/$employeeId", 'local');

        DB::transaction(function () use (
            $companyId,
            $employeeId,
            $input,
            $category,
            $proofPath,
            $expenseDate
        ) {
            Employee::where('id', $employeeId)
                ->lockForUpdate()
                ->firstOrFail();

            ExpenseClaim::create([
                'companyId' => $companyId,
                'employeeId' => $employeeId,
                'expenseCategoryId' => $category->id,
                'expenseName' => $input['expenseName'],
                'expenseDate' => $expenseDate,
                'expenseProof' => $proofPath,
                'description' => $input['description'],
                'status' => 'Unpaid',
            ]);
        });

        return response()->json([
            'success' => 'Expense claim submitted successfully.',
        ]);
    }

    public function proof($id)
    {
        [$companyId, $employeeId] = $this->auth();

        $claim = ExpenseClaim::where('id', $id)
            ->where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('delete', 0)
            ->firstOrFail();

        $disk = Storage::disk('local');

        abort_unless(
            $claim->expenseProof && $disk->exists($claim->expenseProof),
            404,
            'Expense proof not found.'
        );

        return $disk->response(
            $claim->expenseProof,
            basename($claim->expenseProof),
            ['Content-Disposition' => 'inline']
        );
    }

    private function auth(): array
    {
        $companyId = Session::get('company_id');
        $employeeId = Session::get('employeeId');

        abort_unless($companyId && $employeeId, 401);

        $active = Employee::where('id', $employeeId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('status', 1)
            ->exists();

        abort_unless($active, 403, 'Your account is not active.');

        return [$companyId, $employeeId];
    }
}
