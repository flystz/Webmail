<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\IW_EMAIL;
use Illuminate\Support\Str;

class EmailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Email Notifikasi Penerimaan Dokumen
        IW_EMAIL::create([
            'ID_EMAIL' => (string) Str::uuid(),
            'ID_PENERIMAAN' => 'DOC-' . date('YmdHis') . '-001',
            'MODUL' => 'DOKUMEN',
            'EMAIL_FROM' => 'noreply@perusahaan.com',
            'EMAIL_TO' => 'dhizahayati23@gmail.com',
            'EMAIL_BB' => null,
            'EMAIL_CC' => 'admin@perusahaan.com',
            'EMAIL_SUBJECT' => 'Notifikasi Penerimaan Dokumen - ' . date('d/m/Y'),
            'EMAIL_CONTENT' => 'Kepada Yth. Bapak/Ibu,

Dengan hormat,

Kami informasikan bahwa dokumen yang Anda kirimkan telah kami terima dengan baik pada tanggal ' . date('d F Y') . '.

Detail Dokumen:
- Nomor Penerimaan: DOC-' . date('YmdHis') . '-001
- Jenis Dokumen: Proposal Pengajuan
- Status: Dalam Proses Verifikasi
- Estimasi Waktu Proses: 3-5 Hari Kerja

Dokumen Anda akan segera diproses oleh tim terkait. Kami akan mengirimkan pemberitahuan lebih lanjut melalui email ini.

Jika ada pertanyaan, silakan hubungi customer service kami di 021-1234567 atau email ke cs@perusahaan.com

Hormat kami,
Tim Administrasi
PT. Perusahaan Indonesia',
            'STATUS' => 'HARUS_DIKIRIM',
            'CREATE_BY' => 'SYSTEM',
            'CREATE_DATE' => now(),
            'LAST_UPDATE_BY' => null,
            'LAST_UPDATE_DATE' => null,
        ]);

        // 2. Email Konfirmasi Pembayaran
        IW_EMAIL::create([
            'ID_EMAIL' => (string) Str::uuid(),
            'ID_PENERIMAAN' => 'INV-' . date('YmdHis') . '-002',
            'MODUL' => 'PEMBAYARAN',
            'EMAIL_FROM' => 'finance@perusahaan.com',
            'EMAIL_TO' => 'kyasa422@gmail.com',
            'EMAIL_BB' => null,
            'EMAIL_CC' => 'accounting@perusahaan.com',
            'EMAIL_SUBJECT' => 'Konfirmasi Pembayaran Invoice #INV-' . date('Ymd') . '-002',
            'EMAIL_CONTENT' => 'Kepada Yth. Bapak/Ibu,

Terima kasih atas kepercayaan Anda menggunakan layanan kami.

Kami dengan senang hati mengkonfirmasi bahwa pembayaran Anda telah kami terima dan diverifikasi.

Detail Pembayaran:
- Nomor Invoice: INV-' . date('Ymd') . '-002
- Tanggal Pembayaran: ' . date('d F Y H:i') . '
- Jumlah Dibayar: Rp 2.500.000,-
- Metode Pembayaran: Transfer Bank (BCA)
- Status: LUNAS

Invoice dan bukti pembayaran dapat Anda unduh melalui portal customer kami atau hubungi tim finance untuk informasi lebih lanjut.

Terima kasih,
Divisi Finance
PT. Perusahaan Indonesia
Email: finance@perusahaan.com | Tel: 021-1234567',
            'STATUS' => 'HARUS_DIKIRIM',
            'CREATE_BY' => 'SYSTEM',
            'CREATE_DATE' => now(),
            'LAST_UPDATE_BY' => null,
            'LAST_UPDATE_DATE' => null,
        ]);

        // 3. Email Pengingat Meeting
        IW_EMAIL::create([
            'ID_EMAIL' => (string) Str::uuid(),
            'ID_PENERIMAAN' => 'MTG-' . date('YmdHis') . '-003',
            'MODUL' => 'MEETING',
            'EMAIL_FROM' => 'hrd@perusahaan.com',
            'EMAIL_TO' => 'dhizahayati23@gmail.com',
            'EMAIL_BB' => null,
            'EMAIL_CC' => 'sekretaris@perusahaan.com',
            'EMAIL_SUBJECT' => 'Reminder: Meeting Evaluasi Project - Besok Pukul 10.00 WIB',
            'EMAIL_CONTENT' => 'Kepada Yth. Bapak/Ibu,

Ini adalah pengingat untuk meeting yang akan dilaksanakan besok.

Detail Meeting:
- Topik: Evaluasi Progress Project Q4 2025
- Tanggal: ' . date('l, d F Y', strtotime('+1 day')) . '
- Waktu: 10.00 - 12.00 WIB
- Tempat: Ruang Meeting Lt. 3 / Zoom (Hybrid)
- Kode Zoom: 123-456-789

Agenda Meeting:
1. Review pencapaian target bulan ini
2. Pembahasan kendala dan solusi
3. Perencanaan strategi bulan depan
4. Q&A dan diskusi

Mohon persiapkan:
- Laporan progress masing-masing tim
- Data pendukung (chart/grafik jika ada)
- Daftar pertanyaan atau usulan

Kehadiran Bapak/Ibu sangat kami harapkan. Jika berhalangan hadir, mohon konfirmasi paling lambat H-1.

Salam,
Human Resources Department
PT. Perusahaan Indonesia',
            'STATUS' => 'HARUS_DIKIRIM',
            'CREATE_BY' => 'SYSTEM',
            'CREATE_DATE' => now(),
            'LAST_UPDATE_BY' => null,
            'LAST_UPDATE_DATE' => null,
        ]);

        // 4. Email Persetujuan Cuti
        IW_EMAIL::create([
            'ID_EMAIL' => (string) Str::uuid(),
            'ID_PENERIMAAN' => 'CUTI-' . date('YmdHis') . '-004',
            'MODUL' => 'HRD',
            'EMAIL_FROM' => 'hrd@perusahaan.com',
            'EMAIL_TO' => 'kyasa422@gmail.com',
            'EMAIL_BB' => null,
            'EMAIL_CC' => 'manager@perusahaan.com',
            'EMAIL_SUBJECT' => 'Pengajuan Cuti Anda Telah Disetujui',
            'EMAIL_CONTENT' => 'Kepada Yth. Bapak/Ibu,

Dengan ini kami informasikan bahwa pengajuan cuti Anda telah DISETUJUI.

Informasi Cuti:
- Nomor Pengajuan: CUTI-' . date('YmdHis') . '-004
- Jenis Cuti: Cuti Tahunan
- Tanggal Mulai: ' . date('d F Y', strtotime('+3 days')) . '
- Tanggal Selesai: ' . date('d F Y', strtotime('+7 days')) . '
- Lama Cuti: 5 Hari Kerja
- Sisa Cuti Tahunan: 7 Hari

Catatan:
- Pastikan serah terima pekerjaan kepada rekan kerja yang ditunjuk
- Update status email dan voicemail selama cuti
- Hubungi HRD jika ada perubahan rencana cuti

Selamat menikmati waktu istirahat Anda. Kami tunggu kembali dengan semangat baru!

Salam,
HR Department
PT. Perusahaan Indonesia
Ext: 123 | hrd@perusahaan.com',
            'STATUS' => 'HARUS_DIKIRIM',
            'CREATE_BY' => 'SYSTEM',
            'CREATE_DATE' => now(),
            'LAST_UPDATE_BY' => null,
            'LAST_UPDATE_DATE' => null,
        ]);

        // 5. Email Laporan Bulanan
        IW_EMAIL::create([
            'ID_EMAIL' => (string) Str::uuid(),
            'ID_PENERIMAAN' => 'RPT-' . date('YmdHis') . '-005',
            'MODUL' => 'REPORT',
            'EMAIL_FROM' => 'report@perusahaan.com',
            'EMAIL_TO' => 'dhizahayati23@gmail.com',
            'EMAIL_BB' => 'kyasa422@gmail.com',
            'EMAIL_CC' => 'management@perusahaan.com',
            'EMAIL_SUBJECT' => 'Laporan Kinerja Bulanan - ' . date('F Y'),
            'EMAIL_CONTENT' => 'Kepada Yth. Management Team,

Berikut kami sampaikan laporan kinerja untuk periode ' . date('F Y') . '.

Ringkasan Kinerja:

1. PENJUALAN
   Target: Rp 500 Juta
   Realisasi: Rp 532 Juta
   Pencapaian: 106%

2. CUSTOMER ACQUISITION
   Target: 150 Pelanggan
   Realisasi: 142 Pelanggan
   Pencapaian: 95%

3. CUSTOMER SATISFACTION
   Target: 85%
   Realisasi: 89%
   Pencapaian: 105%

Highlight Bulan Ini:
- Target penjualan tercapai 106% dari target
- Peningkatan customer satisfaction sebesar 4%
- Customer acquisition sedikit di bawah target (95%)
- Trend positif untuk 3 bulan ke depan

Dokumen Terlampir:
- Laporan Lengkap (PDF)
- Analisis Data (Excel)
- Presentasi Summary (PPT)

Untuk detail lengkap dan pembahasan lebih lanjut, meeting review akan diadakan pada ' . date('d F Y', strtotime('+2 days')) . '.

Best Regards,
Business Intelligence Team
PT. Perusahaan Indonesia',
            'STATUS' => 'HARUS_DIKIRIM',
            'CREATE_BY' => 'SYSTEM',
            'CREATE_DATE' => now(),
            'LAST_UPDATE_BY' => null,
            'LAST_UPDATE_DATE' => null,
        ]);
    }
}
