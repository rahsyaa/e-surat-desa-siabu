<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class LetterStatusNotification extends Notification
{
    use Queueable;

    protected $submission;
    protected $action;

    public function __construct($submission, $action)
    {
        $this->submission = $submission;
        $this->action = $action;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        $statusText = [
            'verified' => 'telah diverifikasi',
            'approved' => 'telah disetujui',
            'completed' => 'telah selesai',
            'rejected' => 'ditolak',
        ];

        return (new MailMessage)
            ->subject('Status Pengajuan Surat - ' . $this->submission->submission_number)
            ->line('Pengajuan surat Anda ' . $statusText[$this->action] . '.')
            ->line('Nomor Pengajuan: ' . $this->submission->submission_number)
            ->line('Jenis Surat: ' . $this->submission->letterType->name)
            ->action('Lihat Detail', url('/warga/letters/' . $this->submission->id))
            ->line('Terima kasih telah menggunakan layanan kami!');
    }

    public function toArray($notifiable)
    {
        return [
            'submission_id' => $this->submission->id,
            'submission_number' => $this->submission->submission_number,
            'action' => $this->action,
            'letter_type' => $this->submission->letterType->name,
        ];
    }
}