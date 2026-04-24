<?php

namespace App\Notifications;

use App\Models\PengajuanSurat;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SuratDiproses extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public PengajuanSurat $pengajuan) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Update Pengajuan Surat - ' . $this->pengajuan->nama_jenis_surat)
            ->greeting('Halo, ' . $notifiable->nama);

        if ($this->pengajuan->status === 'disetujui') {
            $mail->line('Pengajuan surat Anda telah **disetujui**.')
                 ->action('Download Surat', route('warga.pengajuan.show', $this->pengajuan));
        } else {
            $mail->line('Pengajuan surat Anda **ditolak** dengan alasan:')
                 ->line($this->pengajuan->catatan_admin);
        }

        return $mail->line('Nomor Surat: ' . ($this->pengajuan->nomor_surat ?? '-'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'pengajuan_id' => $this->pengajuan->id,
            'jenis_surat'  => $this->pengajuan->nama_jenis_surat,
            'status'       => $this->pengajuan->status,
            'catatan'      => $this->pengajuan->catatan_admin,
            'file_output'  => $this->pengajuan->file_output,
        ];
    }
}
