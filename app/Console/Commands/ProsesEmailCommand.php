<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Mail\KirimEmail;
use App\Models\IW_EMAIL;
use App\Models\IW_EMAIL_LOG;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ProsesEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:proses';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Proses pengiriman email otomatis dari tabel IW_EMAIL';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $emails = IW_EMAIL::where('STATUS', 'HARUS_DIKIRIM')->get();

    if($emails->isEmpty()){
        $this->info("Tidak ada email yang harus dikirim.");
        return;
    }

    foreach ($emails as $email) {
        try {
            // Validasi email_to
            if (empty($email->EMAIL_TO)) {
                $this->error("Email ID {$email->ID_EMAIL} tidak memiliki alamat tujuan.");
                continue;
            }

            Mail::to($email->EMAIL_TO)->send(new KirimEmail($email));

            $email->STATUS = 'TERKIRIM';
            $email->save();

            IW_EMAIL_LOG::create([
                'ID_EMAIL_LOG' => (string) Str::uuid(),
                'ID_EMAIL' => (string) $email->ID_EMAIL,
                'STATUS' => 'TERKIRIM',
                'CREATE_BY' => 'SYSTEM',
                'CREATE_DATE' => now(),
            ]);

            $this->info("Email {$email->EMAIL_TO} berhasil dikirim.");

        } catch (\Exception $e) {
            $emailId = ($email->ID_EMAIL ?? null);
            $email->STATUS = 'GAGAL';
            $email->save();

            IW_EMAIL_LOG::create([
                'ID_EMAIL_LOG' => (string) Str::uuid(),
                'ID_EMAIL' => (string) $emailId,
                'STATUS' => 'GAGAL',
                'CREATE_BY' => 'SYSTEM',
                'CREATE_DATE' => now(),
            ]);

            $this->error("Gagal mengirim email {$email->EMAIL_TO}: " . $e->getMessage());
        }
    }
    
    $this->info("Proses email selesai.");
}


}
