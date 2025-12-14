<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Mail\KirimEmail;
use App\Models\IW_EMAIL;
use App\Models\IW_EMAIL_LOG;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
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
        $emails = IW_EMAIL::where('status', 'HARUS_DIKIRIM')->get();
//bikin validasi nanti klo butuh
        if($emails->isEmpty()){
            $this->info("Tidak ada email yang harus dikirim.");
            return;
        }

        foreach ($emails as $email) {
            try {
                $this->line("Processing email ID: {$email->id_email}");
                
                // Validasi EMAIL_TO
                if (empty($email->email_to)) {
                    $this->error("Email ID {$email->id_email} tidak memiliki alamat tujuan.");
                    continue;
                }

                $this->line("Sending email to: {$email->email_to}");
                Mail::to($email->email_to)->send(new KirimEmail($email));
                $this->line("Email sent successfully");

                // Update status ke TERKIRIM - gunakan lowercase untuk key
                $updated = DB::table('IW_EMAIL')
                    ->where('id_email', $email->id_email)
                    ->update(['status' => 'TERKIRIM']);
                
                $this->line("Status update result: " . ($updated ? 'SUCCESS' : 'FAILED'));

                // Create log
                $emailId = ($email->id_email ?? null);

                IW_EMAIL_LOG::create([
                'ID_EMAIL_LOG' => (string) Str::uuid(),
                'ID_EMAIL' => (string) $emailId,
                'STATUS' => 'TERKIRIM',
                'CREATE_BY' => 'SYSTEM',
                'CREATE_DATE' => now(),
            ]);

                $this->info("Email {$email->email_to} berhasil dikirim.");

            } catch (\Exception $e) {
                $this->error("ERROR: " . $e->getMessage());
                
                $emailId = ($email->id_email ?? null);
                
                // Update status ke GAGAL - gunakan lowercase untuk key
                $updated = DB::table('IW_EMAIL')
                    ->where('id_email', $emailId)
                    ->update(['status' => 'GAGAL']);
                
                $this->line("Error status update result: " . ($updated ? 'SUCCESS' : 'FAILED'));

                // Create log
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
        
        $this->info("Proses email selesai.");    }
}