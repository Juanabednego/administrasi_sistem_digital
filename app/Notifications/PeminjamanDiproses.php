<?php

namespace App\Notifications;

use App\Models\Peminjaman;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PeminjamanDiproses extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Peminjaman $peminjaman) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $status = Peminjaman::STATUS[$this->peminjaman->status] ?? $this->peminjaman->status;

        $mail = (new MailMessage)
            ->subject('Update Peminjaman - ' . $this->peminjaman->aset->nama)
            ->greeting('Halo, ' . $notifiable->nama)
            ->line("Status peminjaman **{$this->peminjaman->aset->nama}** Anda: **{$status}**");

        if ($this->peminjaman->catatan_admin) {
            $mail->line('Catatan: ' . $this->peminjaman->catatan_admin);
        }

        return $mail->action('Lihat Detail', route('warga.peminjaman.index'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'peminjaman_id' => $this->peminjaman->id,
            'aset'          => $this->peminjaman->aset->nama,
            'status'        => $this->peminjaman->status,
            'catatan'       => $this->peminjaman->catatan_admin,
        ];
    }
}
