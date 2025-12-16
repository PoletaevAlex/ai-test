<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface ContractManagerRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel): Builder;

    public function insertArray(array $array): void;

    public function getMaxNumberByObjectId(ObjectModel $objectModel): int;

    public function getAll(ObjectModel $objectModel);
}
