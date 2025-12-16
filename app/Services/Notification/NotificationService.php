<?php
declare(strict_types=1);

namespace App\Services\Notification;

use App\Dto\Notifications\NotificationTableDto;
use App\Models\User;
use App\Repositories\Notification\NotificationRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\EloquentDataTable;

class NotificationService
{
    public function __construct(protected NotificationRepositoryInterface $repository)
    {
    }

    public function datatable(User $user, NotificationTableDto $dto): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($user))
            ->setTransformer(function (DatabaseNotification $notification) {
                return $this->transform($notification);
            })
            ->filter(function (Builder $query) use ($dto) {
                $this->applyFilters($query, $dto);
            });
    }

    public function getLatestUnread(User $user, int $limit = 5): Collection
    {
        $notifications = $this->repository->getLatestUnread($user, $limit);

       return $notifications->map(function (DatabaseNotification $notification) {
            return $this->transform($notification);
        });
    }

    private function transform(DatabaseNotification $notification): array
    {
        return [
            'id' => $notification->id,
            'read_at' => $notification->read_at,
            'created_at' => $notification->created_at,
            'message' => $notification->data['message'],
        ];
    }

    private function applyFilters(Builder $query, NotificationTableDto $dto): void
    {
        if ($dto->search !== null) {
            $search = prepare_keyword($dto->search);
            $query->where(function (Builder $subQuery) use ($search) {
                $subQuery->whereRaw("(data::json)->>'message' ilike ?", [$search]);
            });
        }

        if ($dto->period->start) {
            $query->where('created_at', '>=', $dto->period->start);
        }

        if ($dto->period->end) {
            $query->where('created_at', '<=', $dto->period->end);
        }
    }
}