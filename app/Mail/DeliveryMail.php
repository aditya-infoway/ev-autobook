<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DeliveryMail extends Mailable
{
    use Queueable, SerializesModels;

    public $lead;
    public $userCompany;
    public $useraccount;
    protected $pdfContent;
    protected $fileName;

    public function __construct($lead, $userCompany, $useraccount, $pdfContent, $fileName)
    {
        $this->lead        = $lead;
        $this->userCompany = $userCompany;
        $this->useraccount = $useraccount;
        $this->pdfContent  = $pdfContent;
        $this->fileName    = $fileName;
    }

    public function build()
    {
        return $this->subject('Delivery Challan' . ' - ' . ($this->userCompany->companyName ?? ''))
            ->view('pages.emails.delivery_challan')
            ->attachData($this->pdfContent, $this->fileName, [
                'mime' => 'application/pdf',
            ]);
    }
}