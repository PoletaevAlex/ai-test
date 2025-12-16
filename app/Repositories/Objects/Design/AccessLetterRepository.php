<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Dto\Objects\Design\AccessLetterDto;
use App\Models\DataBanks\DataBank;
use App\Models\Objects\Design\AccessLetter;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;

class AccessLetterRepository implements AccessLetterRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel): Builder
    {
        return AccessLetter::select(
            'id',
            'number',
            'file',
            'file_name',
            'created_at'
        )
            ->where('object_id', $objectModel->id);
    }

    public function store(AccessLetterDto $dto): AccessLetter
    {
        return AccessLetter::create($dto->toArray());
    }
}