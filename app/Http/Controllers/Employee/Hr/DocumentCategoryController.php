<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DocumentCategoryController extends Controller
{
    private function company(): int
    {
        abort_unless(session('company_id') && session('employeeId'), 401);

        return session('company_id');
    }

    public function listing()
    {
        $rows = DB::table('hr_document_categories')->where('company_id', $this->company())
            ->latest('id')->get(['id', 'name', 'status', 'created_at']);

        return response()->json(['data' => $rows]);
    }

    public function save(Request $request)
    {
        $company = $this->company();
        $data = $request->validate([
            'id' => 'nullable|integer|min:1',
            'name' => 'required|string|max:100',
            'status' => 'required|boolean',
        ]);
        $values = ['name' => $data['name'], 'status' => $data['status'], 'updated_at' => now()];
        $categories = DB::table('hr_document_categories')->where('company_id', $company);
        try {
            if (! empty($data['id'])) {
                $categories->where('id', $data['id']);
                abort_unless($categories->exists(), 404);
                $categories->update($values);
            } else {
                $categories->insert($values + ['company_id' => $company, 'created_at' => now()]);
            }
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['name' => 'This document category already exists.']);
        }

        return response()->noContent();
    }
}
