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
        return $this->subject($this->emailData->email_subject ?? $this->emailData->EMAIL_SUBJECT)
                    ->view('email_template')
                    ->with([
                        'content' => $this->emailData->email_content ?? $this->emailData->EMAIL_CONTENT,
                        'subject' => $this->emailData->email_subject ?? $this->emailData->EMAIL_SUBJECT,
                        'emailTo' => $this->emailData->email_to ?? $this->emailData->EMAIL_TO,
                        'emailFrom' => $this->emailData->email_from ?? $this->emailData->EMAIL_FROM,
                        'modul' => $this->emailData->modul ?? $this->emailData->MODUL,
                        'idPenerimaan' => $this->emailData->id_penerimaan ?? $this->emailData->ID_PENERIMAAN,
                        'tanggal' => $this->emailData->create_date ?? $this->emailData->CREATE_DATE,
                    ]);
    }
}
