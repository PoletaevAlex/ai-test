<?php
declare(strict_types=1);

namespace App\Repositories\Notification;

use App\Models\User;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;

class NotificationRepository implements NotificationRepositoryInterface
{
    public function datatableBuilder(User $user): Builder
    {
        return DatabaseNotification::select('id', 'created_at', 'data', 'read_at')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $user->id);
        ;
    }

    public function markAsRead(DatabaseNotification $notification): void
    {
        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }
    }

    public function getCount(User $user): int
    {
        return $user->unreadNotifications()->count();
    }

    public function getLatestUnread(User $user, int $limit = 5): Collection
    {
        return $this->datatableBuilder($user)
            ->whereNull('read_at')
            ->latest()
            ->limit($limit)
            ->get();
    }
}
