<?php

namespace App\Http\Controllers;

use App\Models\CustomerData;
use App\Support\CustomerDataExcel;
use App\Support\CustomerDataFields;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class CustomerDataController extends Controller
{
    public function index()
    {
        return view('pages.customer_data', [
            'fields' => CustomerDataFields::all(),
            'groups' => CustomerDataFields::groups(),
        ]);
    }

    public function getData(Request $request)
    {
        if (!Session::get('companyId')) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = min(100, max(1, (int) $request->input('length', 10)));

        $base  = $this->baseQuery();
        $total = (clone $base)->count();

        $this->applySearch($base, $request);
        $filtered = (clone $base)->count();

        // column 0 = #, uske baad fields usi order me
        $keys     = CustomerDataFields::keys();
        $orderBy  = $keys[(int) $request->input('order.0.column', 0) - 1] ?? 'id';
        $orderDir = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $rows = $base->orderBy($orderBy, $orderDir)->offset($start)->limit($length)->get();

        $fields = CustomerDataFields::all();
        $data = $rows->map(function ($r) use ($fields) {
            $raw = $r->getAttributes();
            $out = ['encrypted_id' => Crypt::encryptString((string) $r->id)];

            foreach ($fields as $key => [$label, $type]) {
                $v = $raw[$key] ?? '';
                if ($type === 'date' && $v !== '') $v = date('d-m-Y', strtotime($v));
                $out[$key] = $v;
            }
            $out['steps'] = CustomerDataFields::steps($raw);

            return $out;
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function demo()
    {
        return $this->download(CustomerDataExcel::template(), 'customer_data_demo.xlsx');
    }

    public function export(Request $request)
    {
        @set_time_limit(300);

        $query = $this->baseQuery();
        $this->applySearch($query, $request);

        $rows = (function () use ($query) {
            foreach ($query->orderBy('id')->cursor() as $r) {
                yield $r->getAttributes();
            }
        })();

        return $this->download(CustomerDataExcel::export($rows), 'customer_data_' . date('d-m-Y_His') . '.xlsx');
    }

    public function import(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);
        if (session('companyYearStatus') == 1) {
            return response()->json([
                'error' => 'The current financial year is closed. Import is not allowed.'
            ], 422);
        }

        $request->validate(
            [
                'excelFile' => 'required|file|mimes:xlsx,xls,csv,txt|max:5120',
            ],
            [
                'excelFile.required' => 'Please select an Excel file.',
                'excelFile.file'    => 'The uploaded file is invalid.',
                'excelFile.mimes'   => 'Only XLSX, XLS, CSV, and TXT files are allowed.',
                'excelFile.max'     => 'The file size must not exceed 5MB.',
            ]
        );

        @set_time_limit(300);

        try {
            $result = CustomerDataExcel::read($request->file('excelFile')->getRealPath());
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'error' => 'Unable to read the uploaded file. Please use the provided demo file.'
            ], 422);
        }

        $errors = $result['errors'];
        $imported = 0;

        DB::transaction(function () use ($result, $companyId, $companyyearId, &$errors, &$imported) {
            // Pehle se saved chassis no dobara import na ho
            $seen = $this->baseQuery()->whereNotNull('chassisNo')->pluck('chassisNo')
                ->mapWithKeys(fn ($c) => [strtoupper($c) => true])->all();

            foreach ($result['rows'] as $rowNo => $data) {
                $chassis = strtoupper((string) $data['chassisNo']);
                if ($chassis !== '') {
                    if (isset($seen[$chassis])) {
                        $errors[] = "Row {$rowNo} - Chassis No {$data['chassisNo']} already exists.";
                        continue;
                    }
                    $seen[$chassis] = true;
                }

                CustomerData::create($data + [
                    'companyId'     => $companyId,
                    'companyyearId' => $companyyearId,
                    'delete'        => 0,
                ]);
                $imported++;
            }
        });

        return response()->json([
            'imported' => $imported,
            'skipped'  => count($errors),
            'errors'   => array_slice($errors, 0, 100),
            'unknown'  => $result['unknown'],
        ]);
    }

    public function destroy($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid ID'], 404);
        }

        $done = $this->baseQuery()->where('id', $id)->update(['delete' => 1]);

        return $done
            ? response()->json(['success' => 'Customer data deleted successfully.'])
            : response()->json(['error' => 'Customer record not found.'], 404);
    }

    private function baseQuery()
    {
        return CustomerData::query()
            ->where('companyId', Session::get('companyId'))
            ->where('companyyearId', Session::get('companyyearId'))
            ->where('delete', 0);
    }

    private function applySearch($query, Request $request): void
    {
        $search = trim((string) $request->input('search.value', ''));
        if ($search === '') return;

        $columns = [
            'customerName', 'mobileNo', 'cityName', 'bookingNo', 'quotationNo', 'modelName', 'variantName',
            'colourName', 'chassisNo', 'batteryNo', 'motorNo', 'dmsInvoiceNo', 'policyNo',
            'rtoApplicationNo', 'rtoRegistrationNo',
        ];

        $query->where(function ($q) use ($columns, $search) {
            foreach ($columns as $c) {
                $q->orWhere($c, 'like', "%{$search}%");
            }
        });
    }

    private function download(Spreadsheet $book, string $name)
    {
        return response()->streamDownload(
            fn () => (new Xlsx($book))->save('php://output'),
            $name,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }
}
