<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\HelpDeskTicket;
use App\Models\HelpDeskType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class EmployeeHelpDeskController extends Controller
{
    public function index()
    {
        $this->auth();

        return view('employee.employee_help_desk');
    }

    public function nextTicketNo()
    {
        [$companyId, $employeeId] = $this->auth();

        $lastNumber = HelpDeskTicket::where('companyId', $companyId)
            ->where('delete', 0)
            ->selectRaw("MAX(CAST(SUBSTRING(ticketNo, 4) AS UNSIGNED)) as lastNumber")
            ->value('lastNumber');

        $nextNumber = ((int) $lastNumber) + 1;

        return response()->json([
            'ticketNo' => 'HD-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT),
        ]);
    }

    public function data()
    {
        [$companyId, $employeeId] = $this->auth();

        $types = HelpDeskType::where('companyId', $companyId)
            ->where('status', 1)
            ->where('delete', 0)
            ->orderBy('ticketType')
            ->get(['id', 'ticketType']);

        $tickets = DB::table('helpdeskticket as t')
            ->leftJoin('helpdesktype as ht', 'ht.id', '=', 't.ticketTypeId')
            ->where('t.companyId', $companyId)
            ->where('t.employeeId', $employeeId)
            ->where('t.delete', 0)
            ->orderByDesc('t.id')
            ->select(
                't.id',
                't.ticketNo',
                't.priority',
                't.status',
                't.created',
                'ht.ticketType'
            )
            ->get()
            ->map(fn($ticket) => [
                'id'         => $ticket->id,
                'ticketNo'   => $ticket->ticketNo,
                'ticketType' => $ticket->ticketType ?? '-',
                'priority'   => $ticket->priority,
                'status'     => $ticket->status,
                'created'    => $ticket->created
                    ? \Carbon\Carbon::parse($ticket->created)->format('d-m-Y h:i A')
                    : '-',
            ]);

        return response()->json([
            'types'   => $types,
            'tickets' => $tickets,
        ]);
    }

    public function store(Request $request)
    {
        [$companyId, $employeeId] = $this->auth();

        $input = $request->validate([
            'ticketTypeId' => 'required|integer',
            'priority' => 'required|in:Low,Medium,High,Urgent',
            'description' => [
                'bail',
                'required',
                'string',
                'max:2000',
                'not_regex:/^\s*$/',
            ],
        ], [
            'ticketTypeId.required' => 'Please select a ticket type.',
            'priority.required' => 'Please select priority.',
            'description.required' => 'Please enter description.',
            'description.not_regex' => 'Description cannot contain only spaces.',
            'description.max' => 'Description cannot exceed 2000 characters.',
        ]);

        $type = HelpDeskType::where('id', $input['ticketTypeId'])
            ->where('companyId', $companyId)
            ->where('status', 1)
            ->where('delete', 0)
            ->firstOrFail();

        $ticket = DB::transaction(function () use ($companyId, $employeeId, $input, $type) {
            Employee::where('id', $employeeId)->lockForUpdate()->firstOrFail();

            $lastId = HelpDeskTicket::where('companyId', $companyId)
                ->lockForUpdate()
                ->max('id');

            $ticketNo = 'HD-' . str_pad(($lastId + 1), 4, '0', STR_PAD_LEFT);

            return HelpDeskTicket::create([
                'companyId'    => $companyId,
                'employeeId'   => $employeeId,
                'ticketNo'     => $ticketNo,
                'ticketTypeId' => $type->id,
                'priority'     => $input['priority'],
                'description'  => $input['description'],
                'status'       => 'Pending',
            ]);
        });

        return response()->json([
            'success'  => 'Help Desk ticket submitted successfully.',
            'ticketNo' => $ticket->ticketNo,
        ]);
    }

    public function pendingCount()
    {
        [$companyId, $employeeId] = $this->auth();

        $count = HelpDeskTicket::where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('status', 'Pending')
            ->where('delete', 0)
            ->count();

        return response()->json(['pending' => $count]);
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
