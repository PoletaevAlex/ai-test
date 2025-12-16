<?php

declare(strict_types=1);

namespace App\Repositories\Roles;

use App\Dto\BaseSearchDto;
use App\Dto\Roles\RoleStoreDto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\Permission\Models\Role;

interface RoleRepositoryInterface
{
    public function getById(int $id): Role;

    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function queryJoin(): Builder;

    public function insert(RoleStoreDto $dto): Role;

    public function update(Role $role, RoleStoreDto $dto): void;
}
