<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use App\Models\HelpDeskTicket;
use App\Models\HelpDeskType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class HelpDeskController extends Controller
{

    public function index()
    {
        return view('employee.hr.help_desk');
    }

    // Ticket Type Master Page
    public function typeIndex()
    {
        return view('employee.hr.help_desk_type');
    }

    // All company tickets
    public function data(Request $request)
    {
        $companyId = $this->companyId();
        $status = $request->input('status');

        $rows = DB::table('helpdeskticket as t')
            ->join('employee as e', 'e.id', '=', 't.employeeId')
            ->leftJoin('helpdesktype as ht', 'ht.id', '=', 't.ticketTypeId')
            ->where('t.companyId', $companyId)
            ->where('t.delete', 0)
            ->when($status, fn($q) => $q->where('t.status', $status))
            ->orderByDesc('t.id')
            ->select(
                't.*',
                'e.name as employeeName',
                'e.departmentType',
                'ht.ticketType'
            )
            ->get();

        $data = $rows->map(fn($r) => [
            'id'           => $r->id,
            'employeeId'   => $r->employeeId,
            'employeeName' => $r->employeeName,
            'department' => $r->departmentType ?? '-',
            'ticketNo'     => $r->ticketNo,
            'ticketType'   => $r->ticketType ?? '-',
            'priority'     => $r->priority,
            'description'  => $r->description,
            'status'       => $r->status,
            'created'      => $r->created
                ? date('d-m-Y', strtotime($r->created))
                : '-',
            'remark'       => $r->actionRemark,
        ]);

        return response()->json(['data' => $data]);
    }

    // Update ticket status
    public function action(Request $request, $id)
    {
        $companyId = $this->companyId();

        $input = $request->validate([
            'action' => 'required|in:Accepted,Rejected,In Process,Resolved',
            'remark' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($id, $companyId, $input) {

            $ticket = HelpDeskTicket::where('companyId', $companyId)
                ->where('delete', 0)
                ->where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            $ticket->update([
                'status'       => $input['action'],
                'actionBy'     => Session::get('employeeId'),
                'actionAt'     => now(),
                'actionRemark' => $input['remark'] ?? null,
            ]);
        });

        return response()->json([
            'success' => 'Ticket status updated successfully.',
        ]);
    }

    // Ticket Types
    public function types()
    {
        return response()->json([
            'data' => HelpDeskType::where('companyId', $this->companyId())
                ->where('delete', 0)
                ->orderBy('ticketType')
                ->get(),
        ]);
    }

    // Add + Update Ticket Type

    public function storeType(Request $request)
    {
        $companyId = $this->companyId();

        $request->merge([
            'ticketType' => trim((string) $request->input('ticketType')),
        ]);

        $data = $request->validate([
            'id' => 'nullable|integer',
            'ticketType' => [
                'bail',
                'required',
                'string',
                'max:100',
                'not_regex:/^\s*$/',
                Rule::unique('helpdesktype', 'ticketType')
                    ->where('companyId', $companyId)
                    ->where('delete', 0)
                    ->ignore($request->input('id')),
            ],
            'status' => 'required|boolean',
        ], [
            'ticketType.required' => 'Please enter ticket type.',
            'ticketType.not_regex' => 'Ticket type cannot contain only spaces.',
            'ticketType.unique' => 'This ticket type already exists.',
            'ticketType.max' => 'Ticket type cannot exceed 100 characters.',
        ]);

        if (!empty($data['id'])) {
            HelpDeskType::where('companyId', $companyId)
                ->where('delete', 0)
                ->findOrFail($data['id'])
                ->update([
                    'ticketType' => $data['ticketType'],
                    'status' => $data['status'],
                ]);
        } else {
            HelpDeskType::create([
                'companyId' => $companyId,
                'ticketType' => $data['ticketType'],
                'status' => $data['status'],
            ]);
        }

        return response()->json([
            'success' => 'Ticket type saved successfully.',
        ]);
    }


    // Soft Delete Ticket Type

    public function destroyType($id)
    {
        $companyId = $this->companyId();

        $type = HelpDeskType::where('companyId', $companyId)
            ->where('delete', 0)
            ->findOrFail($id);

        $isUsed = HelpDeskTicket::where('companyId', $companyId)
            ->where('ticketTypeId', $type->id)
            ->where('delete', 0)
            ->exists();

        if ($isUsed) {
            return response()->json([
                'message' => 'This ticket type is already used in employee tickets. Please deactivate it instead.',
            ], 422);
        }

        $type->update(['delete' => 1]);

        return response()->json([
            'success' => 'Ticket type deleted successfully.',
        ]);
    }


    private function companyId()
    {
        $companyId = Session::get('company_id');

        abort_unless($companyId && Session::get('employeeId'), 401);

        return $companyId;
    }
}
