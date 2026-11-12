<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NotifikasiSistem extends Notification
{
    use Queueable;

    public function __construct(
        public readonly string $judul,
        public readonly string $pesan,
        public readonly ?string $tautan = null,
        public readonly string $kategori = 'umum',
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'tautan' => $this->tautan,
            'kategori' => $this->kategori,
        ];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
