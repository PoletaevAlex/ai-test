<?php

declare(strict_types=1);

namespace App\Repositories\Users;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Design\TeoReminderDto;
use App\Dto\Objects\Expertise\ExpertiseReminderDto;
use App\Dto\Users\UserStoreDto;
use App\Models\Objects\ObjectModel;
use App\Models\Scopes\ActiveScope;
use App\Models\User;
use App\Repositories\Breadcrumb\BreadCrumbRepositoryInterface;
use App\Repositories\Roles\RoleRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRepository implements UserRepositoryInterface, BreadCrumbRepositoryInterface
{
    public function __construct(
        protected RoleRepositoryInterface $roleRepository
    ) {
    }

    public function update(User $user, UserStoreDto $dto): void
    {
        $user->update($dto->toArray());
    }

    public function insert(UserStoreDto $dto): User
    {
        return User::create($dto->toArray());
    }

    public function datatableBuilder(): Builder
    {
        return User::selectRaw("
                users.id as id,
                users.date_of_birth as date_of_birth,
                users.name as name,
                role.name as role_name,
                role.display_name as role,
                users.phone as phone,
                users.email as email,
                users.organization as organization
            ")
            ->leftJoinLateral($this->roleRepository->queryJoin(), 'role')
            ->withoutGlobalScope(ActiveScope::class);
    }

    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = User::select(['id', 'name'])
            ->when($request->q !== null, function ($query) use ($request) {
                $query->where('name', 'ilike', prepare_keyword($request->q ?? ''));
            });
        if ($request->params !== null) {
            foreach ($request->params as $key => $value) {
                /**
                 * @var string $key
                 */
                if ($key == 'notHave') {
                    foreach ($value as $relationship => $item) {
                        $firstKey = array_key_first($item);
                        $query->whereDoesntHave($relationship, function ($query) use ($item, $firstKey) {
                            $query->where($firstKey, $item[$firstKey]);
                        });
                    }
                    continue;
                }
                if (is_array($value)) {
                    $query = $query->whereIn($key, $value);
                    continue;
                }
                $query = $query->where($key, $value);

            }
        }
        return $query->orderBy('name')
            ->paginate(15);
    }

    public function getBreadcrumbTitle(int $id): string
    {
        return User::find($id)->name;
    }

    public function getList(): Collection
    {
        return User::select('id', 'name')->get();
    }

    public function updateTeoReminder(User $user, TeoReminderDto $dto): void
    {
        $user->teoReminds()->syncWithoutDetaching([
            $dto->objectId => [
                'notification_days' => $dto->notificationDays,
            ],
        ]);
    }

    public function getUserRemindersByPermission(string $permission): Collection
    {
        return User::permission($permission)
            ->join('teo_reminds', 'users.id', '=', 'teo_reminds.user_id')
            ->select(
                'users.id as id',
                'teo_reminds.object_id as object_id',
                'teo_reminds.notification_days as notification_days'
            )
            ->get();
    }

    public function updateExpertiseReminder(User $user, ExpertiseReminderDto $dto): void
    {
        $user->expertiseReminds()->syncWithoutDetaching([
            $dto->objectId => [
                'notification_days' => $dto->notificationDays,
            ],
        ]);
    }

    public function getExpertiseDeadline(User $user, ObjectModel $objectModel): ?int
    {
        $relatedObject = $user->expertiseReminds()->find($objectModel->id);
        return $relatedObject?->pivot->notification_days;
    }

    public function getExpertiseRemindersByPermission(string $permission): Collection
    {
        return User::permission($permission)
            ->join('expertise_reminds', 'users.id', '=', 'expertise_reminds.user_id')
            ->select(
                'users.id as id',
                'expertise_reminds.object_id as object_id',
                'expertise_reminds.notification_days as notification_days'
            )
            ->get();
    }
}
