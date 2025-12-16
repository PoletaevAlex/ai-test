<?php

declare(strict_types=1);

namespace App\Repositories\Roles;

use App\Dto\BaseSearchDto;
use App\Dto\Roles\RoleStoreDto;
use App\Enums\Roles\RoleNameEnum;
use App\Models\User;
use App\Repositories\Breadcrumb\BreadCrumbRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\Permission\Models\Role;

class RoleRepository implements RoleRepositoryInterface, BreadCrumbRepositoryInterface
{
    public function getById(int $id): Role
    {
        return Role::where('id', $id)->first();
    }

    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = Role::select(['id', 'display_name as name'])
            ->when($request->q !== null, function ($query) use ($request) {
                $query->where('display_name', 'ilike', prepare_keyword($request->q ?? ''));
            });
        if ($request->params !== null) {
            foreach ($request->params as $key => $value) {
                /**
                 * @var string $key
                 */
                if (is_array($value)) {
                    $query = $query->whereIn($key, $value);
                } else {
                    $query = $query->where($key, $value);
                }
            }
        }
        return $query->orderBy('display_name')
            ->paginate(15);
    }

    public function datatableBuilder(): Builder
    {
        return Role::selectRaw("
            id,
            created_at,
            name,
            display_name
        ");
    }

    public function queryJoin(): Builder
    {
        return Role::query()
            ->leftJoin('model_has_roles', 'model_has_roles.role_id', 'roles.id')
            ->where('model_has_roles.model_type', User::class)
            ->where('model_has_roles.model_id', \DB::raw('users.id'))
            ->limit(1);
    }

    public function getBreadcrumbTitle(int $id): string
    {
        return Role::find($id)->display_name;
    }

    public function insert(RoleStoreDto $dto): Role
    {
        return Role::create([
            'name' => $dto->displayName,
            'display_name' => $dto->displayName
        ]);
    }

    public function update(Role $role, RoleStoreDto $dto): void
    {
        $role->display_name = $dto->displayName;
        if (!RoleNameEnum::tryFrom($role->name)) {
            $role->name = $dto->displayName;
        }
        $role->save();
    }
}
