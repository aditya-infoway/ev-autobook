<?php

namespace App\Console\Commands;

use App\Mail\ServiceReminderMail;
use App\Models\UserCompany;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendServiceReminders extends Command
{
    protected $signature = 'send:service-reminders';
    protected $description = 'Send service reminder emails (before due date and on due date)';

    public function handle()
    {
        $today = Carbon::today();

        // Sirf un companies ke liye jinhone Email Messaging = Yes rakha hai
        $companies = UserCompany::where('emailMessageSetting', 'Yes')->get();

        foreach ($companies as $company) {

            // 2nd email: service date wale din
            $this->sendFor($company, $today->toDateString(), 'due');

            // 1st email: service date se N din pehle
            if (!empty($company->serviceReminderDays) && (int) $company->serviceReminderDays > 0) {
                $targetDate = $today->copy()->addDays((int) $company->serviceReminderDays)->toDateString();
                $this->sendFor($company, $targetDate, 'before');
            }
        }

        $this->info('Service reminders processed.');
    }

    /**
     * $dueDate: jin services ki due date ye hai, unko email bhejna hai
     * $type   : 'before' ya 'due'
     */
    private function sendFor($company, string $dueDate, string $type): void
    {
        $rows = DB::table('booking as b')
            ->join('lead as l', 'l.id', '=', 'b.leadId')
            ->join('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->join('service as s', function ($join) {
                $join->on('s.modelsId', '=', 'l.modelsId')
                     ->on('s.companyId', '=', 'b.companyId');
            })
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('purchasedetails as pd', 'pd.id', '=', 'b.purchasedetailsId')
            ->leftJoin('service_reminder_log as lg', function ($join) use ($type) {
                $join->on('lg.bookingId', '=', 'b.id')
                     ->on('lg.serviceId', '=', 's.id')
                     ->where('lg.type', '=', $type);
            })
            ->where('b.companyId', $company->companyId)
            ->where('b.delete', 0)
            ->where('b.isBooking', 1)                 // vehicle delivery ho chuki hai
            ->whereNotNull('b.bookingDate')
            ->where('l.delete', 0)
            ->where('s.delete', 0)
            ->whereNotNull('ua.email')
            ->where('ua.email', '!=', '')
            ->whereNull('lg.id')                      // pehle mail nahi gaya
            ->whereRaw(
                'DATE_ADD(b.bookingDate, INTERVAL CAST(s.timePeriod AS UNSIGNED) DAY) = ?',
                [$dueDate]
            )
            ->select([
                'b.id as bookingId',
                's.id as serviceId',
                's.serviceNo',
                's.serviceType',
                's.timePeriod',
                'ua.accountName',
                'ua.email',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'pd.chassisNo',
            ])
            ->orderBy('s.serviceNo')
            ->get();

        foreach ($rows as $row) {
            try {
                $label = $this->ordinal((int) $row->serviceNo) . ' Service';
                $dueFormatted = Carbon::parse($dueDate)->format('d-m-Y');

                Mail::to($row->email)->send(
                    new ServiceReminderMail($row, $company, $type, $label, $dueFormatted)
                );

                DB::table('service_reminder_log')->insert([
                    'companyId' => $company->companyId,
                    'bookingId' => $row->bookingId,
                    'serviceId' => $row->serviceId,
                    'type'      => $type,
                    'dueDate'   => $dueDate,
                    'sentAt'    => now(),
                ]);
            } catch (\Throwable $e) {
                // Ek customer ka mail fail ho to baaki ke chalte rahein
                Log::error('Service reminder failed', [
                    'bookingId' => $row->bookingId,
                    'serviceId' => $row->serviceId,
                    'type'      => $type,
                    'error'     => $e->getMessage(),
                ]);
            }
        }
    }

    private function ordinal(int $n): string
    {
        if ($n % 100 >= 11 && $n % 100 <= 13) return $n . 'th';
        return $n . (['th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th'][$n % 10]);
    }
}