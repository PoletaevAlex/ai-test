<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface OfficialRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(ObjectModel $objectModel): Builder;

    public function getAll(ObjectModel $objectModel);

    public function insertArray(array $array): void;

    public function getMaxNumberByObjectId(ObjectModel $objectModel): int;
}
