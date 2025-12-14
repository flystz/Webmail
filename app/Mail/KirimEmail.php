<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class KirimEmail extends Mailable
{
    use Queueable, SerializesModels;

    protected $emailData;

    public function __construct($emailData)
    {
        $this->emailData = $emailData;
    }

    public function build()
    {
        return $this->subject($this->emailData->EMAIL_SUBJECT)
                    ->view('email_template')
                    ->with([
                        'content' => $this->emailData->EMAIL_CONTENT,
                        'subject' => $this->emailData->EMAIL_SUBJECT,
                        'emailTo' => $this->emailData->EMAIL_TO,
                        'emailFrom' => $this->emailData->EMAIL_FROM,
                        'modul' => $this->emailData->MODUL,
                        'idPenerimaan' => $this->emailData->ID_PENERIMAAN,
                        'tanggal' => $this->emailData->CREATE_DATE,
                    ]);
    }
}
