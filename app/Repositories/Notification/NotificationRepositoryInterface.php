<?php
declare(strict_types=1);

namespace App\Repositories\Notification;

use App\Models\User;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;

interface NotificationRepositoryInterface
{
    public function datatableBuilder(User $user): Builder;

    public function markAsRead(DatabaseNotification $notification): void;
    public function getCount(User $user): int;
    public function getLatestUnread(User $user, int $limit = 5): Collection;
}
