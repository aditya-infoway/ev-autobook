<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;


class CategoryController extends Controller
{
    // View page
    public function index()
    {
        return view('branch.category');
    }

    // AJAX for DataTables
    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        // Validate incoming DT params (basic)
        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 15);
        $length = $length > 0 ? $length : 15;

        // Columns mapping: client-side data key => db column
        $columnsMap = [
            0 => 'id',               // SR No column uses id for ordering fallback
            1 => 'categoryName',
            2 => 'status',
            3 => 'created',
        ];

        // Columns that can be searched textually
        $searchableCols = [
            'categoryName','created'
        ];

        // Base query (select only needed columns + formatted dates)
        $selectRaw = implode(', ', [
            'id',
            'categoryName',
            'status',
            "DATE_FORMAT(created, '%d-%m-%Y') as created",
        ]);

        $baseQuery = DB::table('category')
            ->selectRaw($selectRaw)
            ->where('delete', false)
            ->where('companyId', $companyId);

        // Clone for counts BEFORE adding search / order / limit
        $totalRecords = (int) DB::table('category')
        ->where('delete', false)
        ->where('companyId', $companyId)
        ->count();

        // Apply search if present
        $searchValue = trim((string) $request->input('search.value', ''));
        if ($searchValue !== '') {
            $baseQuery->where(function ($q) use ($searchValue, $searchableCols) {
                foreach ($searchableCols as $col) {
                    $q->orWhere($col, 'like', "%{$searchValue}%");
                }
            });
        }

        // Count after filtering
        $filteredRecords = (int) $baseQuery->count();

        // Ordering
        $orderColIndex = $request->input('order.0.column', null);
        $orderDir = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $orderByColumn = $columnsMap[$orderColIndex] ?? 'id';

        $baseQuery->orderBy($orderByColumn, $orderDir);

        // Pagination
        $rows = $baseQuery
            ->offset($start)
            ->limit($length)
            ->get();

        // Map results (DataTables expects array of objects)
        $data = $rows->map(function ($r) {
            // important: encrypt ID for frontend usage
            try {
                $encrypted = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                // fallback (shouldn't happen) — return plain id (not recommended)
                $encrypted = (string)$r->id;
            }

            return [
                'id' => $r->id,
                'encrypted_id' => $encrypted,
                'categoryName' => $r->categoryName,
                'status' => $r->status ? 'Active' : 'Inactive',
                'created' => $r->created,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }

}
