<?php

namespace App\Notifications;

use App\Dto\DocumentGenerationDto;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class DocumentGenerationCompletedNotification extends Notification implements ShouldBroadcast
{
    use Queueable;

    protected DocumentGenerationDto $dto;
    /**
     * Create a new notification instance.
     */
    public function __construct(DocumentGenerationDto $dto)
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

    /**
     * Get the broadcast representation of the notification.
     */
    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'success'   => $this->dto->success,
            'message'   => $this->dto->message,
            'user_id'   => $notifiable->id,
            'timestamp' => now()->toDateTimeString(),
        ]);
    }
}