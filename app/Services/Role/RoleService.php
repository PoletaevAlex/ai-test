<?php

namespace App\Services\Role;

use App\Dto\BaseTableDto;
use App\Dto\Roles\RoleDto;
use App\Dto\Roles\RoleStoreDto;
use App\Enums\Roles\RoleNameEnum;
use App\Repositories\Roles\RoleRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Validation\ValidationException;

class RoleService
{
    public function __construct(
        protected RoleRepositoryInterface $roleRepository
    )
    {}

    public function create(): array
    {
        $config = config('roles');
        return [
            'permissions' => $config['permissions'],
        ];
    }

    public function datatable(BaseTableDto $dto): EloquentDataTable
    {
        return DataTables::eloquent($this->roleRepository->datatableBuilder())
            ->setTransformer(function (Role $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($dto) {
                $query->when($dto->search !== null, function (Builder $query) use ($dto){
                    $query->whereRaw("lower(roles.display_name) like ?", prepare_keyword($dto->search));
                });
            });
    }

    public function store(RoleStoreDto $dto): void
    {
        $role = $this->roleRepository->insert($dto);
        $role->syncPermissions($dto->permissions);
    }

    public function edit(Role $role): array
    {
        $array = $this->create();
        return array_merge($array, [
            'role' => RoleDto::from(
                array_merge($role->only(['id', 'display_name']),
                    [
                        'permissions' => $role->permissions->pluck('name')->toArray()
                    ]
                )
            )
        ]);
    }

    public function update(Role $role, RoleStoreDto $dto): void
    {
        $this->roleRepository->update($role, $dto);
        $role->syncPermissions($dto->permissions);
    }

    /**
     * @throws ValidationException
     */
    public function destroy(Role $role): void
    {
        if (RoleNameEnum::tryFrom($role->name) || $role->users()->count() > 0) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $role->delete();
    }
}
