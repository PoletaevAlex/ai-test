<?php

declare(strict_types=1);

namespace App\Services\Users;

use App\Dto\BaseTableDto;
use App\Dto\Users\UserStoreDto;
use App\Models\User;
use App\Repositories\Roles\RoleRepositoryInterface;
use App\Repositories\Users\UserRepositoryInterface;
use App\Services\Files\FileSystemInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;

class UserService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository,
        protected RoleRepositoryInterface $roleRepository,
        protected FileSystemInterface $fileSystem
    )
    {}

    /** @return array<string,mixed> */
    public function edit(User $user): array
    {
        $user = $user->load('roles');
        $element = $user->only([
            'id', 'image',
            'login', 'name',
            'date_of_birth',
            'phone',
            'email', 'position',
            'passport_series', 'passport_issued',
            'passport_date', 'passport_code',
            'address', 'comment',
            'active',
            'roles',
            'organization'
        ]);
        $element['role'] = $user->roles->first()?->id;
        $element['delete_avatar'] = false;
        return $element;
    }

    public function store(UserStoreDto $dto): int
    {
        $user = $this->userRepository->insert($dto);
        $user->assignRole($this->roleRepository->getById($dto->role)->name);
        if ($dto->image !== null) {
            $user->image = $this->fileSystem->storeFile($dto->image, 'users', "$user->id/avatars");
            $user->save();
        }
        return $user->id;
    }

    public function update(User $user, UserStoreDto $dto): void
    {
        if ($dto->password === null) {
            $dto = $dto->except('password');
        }
        $this->userRepository->update($user, $dto);
        $user->syncRoles($this->roleRepository->getById($dto->role)->name);
        if (($dto->deleteAvatar || $dto->image !== null) && $user->image !== null) {
            $this->fileSystem->deleteFile(
                $this->fileSystem->getDisk($user->getRawOriginal('image'))
            );
            $user->image = null;
        }
        if ($dto->image !== null) {
            $user->image = $this->fileSystem->storeFile($dto->image, 'users', "$user->id/avatars");
        }
        $user->save();
    }

    public function destroy(User $user): void
    {
        if ($user->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $user->delete();
    }


    public function datatable(BaseTableDto $dto): EloquentDataTable
    {
        return DataTables::eloquent($this->userRepository->datatableBuilder())
            ->setTransformer(function (User $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($dto) {
                $query->when($dto->search !== null, function (Builder $query) use ($dto){
                    $search = prepare_keyword($dto->search);
                    $query->whereRaw("lower(users.name) like ? OR lower(role.display_name) like ?  OR lower(users.organization) like ? ", [$search, $search, $search]);
                });
            });
    }
}
