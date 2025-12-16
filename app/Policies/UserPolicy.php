<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Roles\RoleNameEnum;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('users_read');
    }

    public function updateProfile(User $user, User $model): bool
    {
        return $user->id === $model->id || $user->roles->first()->name === RoleNameEnum::ADMIN->value;
    }

    public function updatePassword(User $user, User $model): bool
    {
        if ($user->roles->first()->name === RoleNameEnum::LEADER->value) {
            return $model->roles->first()->name === RoleNameEnum::MANAGER->value;
        }
        return $user->id === $model->id || $user->roles->first()->name === RoleNameEnum::ADMIN->value;
    }

    public function block(User $user, User $model): bool
    {
        return $user->can('users_block');
    }

    public function create(User $user): bool
    {
        return $user->can('users_create');
    }

    public function update(User $user, User $model): bool
    {
        return $user->can('users_update');
    }

    public function delete(User $user, User $model): bool
    {
        return $user->can('users_destroy');
    }

    public function deleteMany(User $user): bool
    {
        return $user->can('users_destroy');
    }
}
