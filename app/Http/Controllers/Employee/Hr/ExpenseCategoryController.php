<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ExpenseCategoryController extends Controller
{
    public function index()
    {
        return view('employee.hr.expense_master');
    }

    public function data()
    {
        return response()->json([
            'data' => ExpenseCategory::where('companyId', $this->companyId())
                ->where('delete', 0)
                ->orderBy('categoryName')
                ->get(),
        ]);
    }

    // Add + Update
    public function store(Request $request)
    {
        $companyId = $this->companyId();

        $input = $request->validate([
            'id' => 'nullable|integer|min:1',
            'categoryName' => 'required|string|max:100',
            'status' => 'required|boolean',
        ]);

        $categoryName = trim($input['categoryName']);
        $id = $input['id'] ?? null;

        // Check duplicate category
        $exists = ExpenseCategory::where('companyId', $companyId)
            ->where('categoryName', $categoryName)
            ->when($id, function ($query) use ($id) {
                $query->where('id', '!=', $id);
            })
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'This expense category already exists.'
            ], 422);
        }

        $data = [
            'categoryName' => $categoryName,
            'status' => $input['status'],
        ];

        if ($id) {
            ExpenseCategory::where('companyId', $companyId)
                ->where('delete', 0)
                ->findOrFail($id)
                ->update($data);
        } else {
            ExpenseCategory::create($data + [
                'companyId' => $companyId,
            ]);
        }

        return response()->json([
            'success' => 'Expense category saved successfully.',
        ]);
    }

    public function destroy($id)
    {
        ExpenseCategory::where('companyId', $this->companyId())
            ->where('delete', 0)
            ->findOrFail($id)
            ->update(['delete' => 1]);

        return response()->json([
            'success' => 'Expense category deleted successfully.',
        ]);
    }

    private function companyId()
    {
        $companyId = Session::get('company_id');

        abort_unless($companyId && Session::get('employeeId'), 401);

        return $companyId;
    }
}
