<?php
declare(strict_types=1);

namespace App\Http\Controllers\Notifications;

use App\Dto\Notifications\NotificationTableDto;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Notifications\NotificationTableRequest;
use App\Repositories\Notification\NotificationRepositoryInterface;
use App\Services\Notification\NotificationService;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct(
        protected NotificationService $service,
        protected NotificationRepositoryInterface $repository
    ) {
    }

    public function datatable(NotificationTableRequest $request): JsonResponse
    {
        return $this->service->datatable(Auth::user(), NotificationTableDto::from($request->validated()))->toJson();
    }

    public function markAsRead(DatabaseNotification $notification): void
    {
        $this->repository->markAsRead($notification);
    }

    public function getCount(): JsonResponse
    {
        return response()->json($this->repository->getCount(Auth::user()));
    }

    public function latest(): JsonResponse
    {
        return response()->json($this->service->getLatestUnread(Auth::user()));
    }
}
