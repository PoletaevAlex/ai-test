<?php

declare(strict_types=1);

namespace App\Repositories\Users;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Design\TeoReminderDto;
use App\Dto\Objects\Expertise\ExpertiseReminderDto;
use App\Dto\Users\UserStoreDto;
use App\Models\Objects\ObjectModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function update(User $user, UserStoreDto $dto): void;

    public function insert(UserStoreDto $dto): User;

    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function getList(): Collection;

    public function updateTeoReminder(User $user, TeoReminderDto $dto): void;

    public function getUserRemindersByPermission(string $permission): Collection;
    public function updateExpertiseReminder(User $user, ExpertiseReminderDto $dto): void;
    public function getExpertiseDeadline(User $user, ObjectModel $objectModel): ?int;
    public function getExpertiseRemindersByPermission(string $permission): Collection;
}
