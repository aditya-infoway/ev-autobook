<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Businessdocument;
use App\Helpers\ImageUploader;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BusinessdocumentController extends Controller
{
    const FOLDER = 'upload/business_document';

    public function index()
    {
        return view('pages.business_document');
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (! $companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('businessdocument as b')
            ->select([
                'b.id',
                'b.businessName',
                'b.document',
                DB::raw("DATE_FORMAT(b.created, '%d-%m-%Y') as created"),
            ])
            ->where('b.companyId', $companyId)
            ->where('b.delete', false);

        $total = (int) (clone $base)->count();

        if ($search !== '') {
            $base->where('b.businessName', 'like', "%{$search}%");
        }

        $filtered = (int) (clone $base)->count();

        // columns => 0:#, 1:action, 2:businessName, 3:document, 4:created
        $orderIndex = $request->input('order.0.column', null);
        $orderDir   = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0 => 'b.id', 2 => 'b.businessName', 4 => 'b.created'];
        $orderBy    = $columnsMap[$orderIndex] ?? 'b.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                     ->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            $ext = strtolower(pathinfo($r->document, PATHINFO_EXTENSION));
            return [
                'id'           => $r->id,
                'encrypted_id' => Crypt::encryptString((string) $r->id),
                'businessName' => $r->businessName,
                'documentUrl'  => $r->document ? asset($r->document) : '',
                'isPdf'        => $ext === 'pdf',
                'created'      => $r->created,
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    public function store(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $validator = Validator::make($request->all(), [
            'businessName' => [
                'required', 'string', 'min:2', 'max:150',
                Rule::unique('businessdocument', 'businessName')
                    ->where('companyId', $companyId)
                    ->where('delete', false),
            ],
            'document' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'businessName.unique' => 'This business name already exists.',
            'document.mimes'      => 'Only image (jpg, png, webp) or PDF allowed.',
            'document.max'        => 'File size must be less than 5 MB.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $path = ImageUploader::store($request->file('document'), self::FOLDER, 'bdoc');

        Businessdocument::create([
            'companyId'    => $companyId,
            'businessName' => $request->businessName,
            'document'     => $path,
        ]);

        return response()->json(['success' => 'Business document saved successfully.']);
    }

    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $row = Businessdocument::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$row) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id'   => $encryptedId,
            'data' => [
                'businessName' => $row->businessName,
                'documentUrl'  => $row->document ? asset($row->document) : '',
                'isPdf'        => strtolower(pathinfo($row->document, PATHINFO_EXTENSION)) === 'pdf',
            ],
        ]);
    }

    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $row = Businessdocument::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$row) return response()->json(['error' => 'Not found'], 404);

        $validator = Validator::make($request->all(), [
            'businessName' => [
                'required', 'string', 'min:2', 'max:150',
                Rule::unique('businessdocument', 'businessName')
                    ->where('companyId', $companyId)
                    ->where('delete', false)
                    ->ignore($row->id),
            ],
            'document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'businessName.unique' => 'This business name already exists.',
            'document.mimes'      => 'Only image (jpg, png, webp) or PDF allowed.',
            'document.max'        => 'File size must be less than 5 MB.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $row->businessName = $request->businessName;

        // Naya file aaya to purani delete karke replace karo
        if ($request->hasFile('document')) {
            $newPath = ImageUploader::store($request->file('document'), self::FOLDER, 'bdoc');
            ImageUploader::delete($row->document);
            $row->document = $newPath;
        }

        $row->save();

        return response()->json(['success' => 'Business document updated successfully.']);
    }

    // soft delete (file server par rehne di hai)
    public function destroy($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $row = Businessdocument::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$row) return response()->json(['error' => 'Not found'], 404);

        $row->delete = true;
        $row->save();

        return response()->json(['success' => 'Business document deleted successfully.']);
    }
}