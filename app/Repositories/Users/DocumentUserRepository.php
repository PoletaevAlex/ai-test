<?php
declare(strict_types=1);

namespace App\Repositories\Users;

use App\Dto\BaseSearchDto;
use App\Models\User;
use App\Models\Users\DocumentUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class DocumentUserRepository implements DocumentUserRepositoryInterface
{

    public function eloquentList(User $user): Builder
    {
        return DocumentUser::selectRaw("
                id,
                section,
                array_files
            ")->where('user_id', $user->id)
            ->orderBy('id');
    }

    public function getId(User $user, int $id): DocumentUser
    {
        return DocumentUser::whereId($id)->where('user_id', $user->id)->first();
    }
}
