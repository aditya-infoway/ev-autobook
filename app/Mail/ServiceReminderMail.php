<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;          // booking/lead/service row
    public $userCompany;
    public $type;          // 'before' or 'due'
    public $serviceLabel;  // e.g. "1st Service"
    public $dueDate;       // formatted d-m-Y

    public function __construct($data, $userCompany, $type, $serviceLabel, $dueDate)
    {
        $this->data         = $data;
        $this->userCompany  = $userCompany;
        $this->type         = $type;
        $this->serviceLabel = $serviceLabel;
        $this->dueDate      = $dueDate;
    }

    public function build()
    {
        $subject = $this->type === 'before'
            ? 'Upcoming ' . $this->serviceLabel . ' Reminder'
            : $this->serviceLabel . ' Due Today';

        return $this->subject($subject . ' - ' . ($this->userCompany->companyName ?? ''))
            ->view('pages.emails.service_reminder');
    }
}