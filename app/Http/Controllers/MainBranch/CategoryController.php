<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\ModelItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;


class CategoryController extends Controller
{
    // View page
    public function index()
    {
        return view('mainbranch.category');
    }

    // AJAX for DataTables
    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (! $companyId) {
            return redirect()->route('signin.form')->withErrors(['Please login first.']);
        }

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

    // Store new category
    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        $addType = Session::get('app_mode');
        if (! $companyId) {
            return redirect()->route('signin.form')->withErrors(['Please login first.']);
        }

        $validated = $request->validate([
            'categoryName' => 'required',
        ]);

        Category::create([
            'companyId' => $companyId,
            'addType' => $addType,
            'categoryName' => $validated['categoryName'],
            'status' => $request->status ? 1 : 0,
        ]);

        return response()->json(['success' => 'Category added successfully.']);
    }

    // Edit (Fetch Single) — expects encrypted id
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (DecryptException $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Unable to decrypt id'], 400);
        }

        $category = Category::find($id);
        if (! $category) {
            return response()->json(['error' => 'Category not found'], 404);
        }

        return response()->json($category);
    }

    // Update — expects encrypted id
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (DecryptException $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Unable to decrypt id'], 400);
        }

        $category = Category::find($id);
        if (! $category) {
            return response()->json(['error' => 'Category not found'], 404);
        }

        // validation - note: unique slug logic may need company scope
        $request->validate([
            'categoryName' => 'required',
        ]);

        $category->update([
            'categoryName' => $request->categoryName,
            'status' => $request->status ? 1 : 0,
        ]);

        return response()->json(['success' => 'Category updated successfully.']);
    }

    // Delete — expects encrypted id
    public function destroy($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (DecryptException $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Unable to decrypt id'], 400);
        }

        $category = Category::find($id);
        if (! $category) {
            return response()->json(['error' => 'Category not found'], 404);
        }

        // CHECK: models table me use ho raha hai ya nahi
        $isUsed = ModelItem::where('categoryId', $id)
                    ->where('delete', 0)
                    ->exists();

        if ($isUsed) {
            return response()->json([
                'error' => 'Category is already used in models. Cannot delete.'
            ], 400);
        }

        // soft delete or delete depending on your app
        $category->delete = true;
        $category->save();

        return response()->json(['success' => 'Category deleted successfully.']);
    }

    public function categoriesList(Request $request)
    {
        $companyId = Session::get('company_id');
        if (! $companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $rows = DB::table('category')
            ->select('id', 'categoryName')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->orderBy('categoryName')
            ->get();

        return response()->json($rows);
    }
}
