<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Mail\KirimEmail;
use App\Models\IW_EMAIL as Email;
use App\Models\IW_EMAIL;
use App\Models\IW_EMAIL_LOG as EmailLog;
use App\Models\IW_EMAIL_LOG;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

use function Symfony\Component\String\s;

class ProsesEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:proses-email-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */


public function handle()
{
    $emails = IW_EMAIL::where('status', 'HARUS_DIKIRIM')->get();

    if($emails->isEmpty()){
        $this->info("Tidak ada email yang harus dikirim.");
        return;
    }

    foreach ($emails as $email) {
        try {
            Mail::to($email->email_to)->send(new KirimEmail($email));

            $email->status = 'TERKIRIM';
            $email->save();

            IW_EMAIL_LOG::create([
                'ID_EMAIL_LOG' => (string) Str::uuid(),
                'ID_EMAIL' => (string) $email->ID_EMAIL,
                'STATUS' => 'TERKIRIM',
                'CREATE_BY' => 'SYSTEM',
                'CREATE_DATE' => now(),
            ]);

            $this->info("Email {$email->email_to} berhasil dikirim.");

        } catch (\Exception $e) {
            $emailId = ($email->ID_EMAIL ?? null);
            $email->status = 'GAGAL';
            $email->save();

            IW_EMAIL_LOG::create([
                'ID_EMAIL_LOG' => (string) Str::uuid(),
                'ID_EMAIL' => (string) $emailId,
                'STATUS' => 'GAGAL',
                'CREATE_BY' => 'SYSTEM',
                'CREATE_DATE' => now(),
            ]);

            $this->error("Gagal mengirim email {$email->email_to}: " . $e->getMessage());
        }
    }
}


}
