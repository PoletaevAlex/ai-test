<?php
declare(strict_types=1);

namespace App\Repositories\Users;

use App\Dto\BaseSearchDto;
use App\Models\User;
use App\Models\Users\DocumentUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface DocumentUserRepositoryInterface
{
    public function eloquentList(User $user): Builder;

    public function getId(User $user, int $id): DocumentUser;
}
