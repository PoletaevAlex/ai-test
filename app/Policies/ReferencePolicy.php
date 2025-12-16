<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Interfaces\ReferenceModelInterface;
use App\Models\User;

class ReferencePolicy
{
    public static string $permission = '';

    public function view(User $user): bool
    {
        return $user->can(sprintf('%s_show', ReferencePolicy::$permission));
    }

    public function viewAny(User $user): bool
    {
        return $user->can(sprintf('%s_read', ReferencePolicy::$permission));
    }

    public function create(User $user): bool
    {
        return $user->can(sprintf('%s_create', ReferencePolicy::$permission));
    }

    public function update(User $user, ReferenceModelInterface $model): bool
    {
        return $user->can(sprintf('%s_update', ReferencePolicy::$permission));
    }

    public function delete(User $user, ReferenceModelInterface $model): bool
    {
        return $user->can(sprintf('%s_destroy', ReferencePolicy::$permission));
    }
}
