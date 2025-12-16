<?php

namespace App\Notifications;

use App\Dto\ImportNotificationDto;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class ImportCompletedNotification extends Notification implements ShouldBroadcast
{
    use Queueable;

    protected ImportNotificationDto $dto;
    /**
     * Create a new notification instance.
     */
    public function __construct(ImportNotificationDto $dto)
    {
        $this->dto = $dto;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['broadcast'];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'success' => $this->dto->success,
            'message' => $this->dto->message,
            'user_id' => $notifiable->id,
            'timestamp' => now()->toDateTimeString(),
        ]);
    }

}
