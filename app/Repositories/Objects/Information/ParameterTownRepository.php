<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Information\ParameterTownFileDto;
use App\Models\Objects\Information\ParameterTown;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class ParameterTownRepository implements ParameterTownRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel): Builder
    {
        return ParameterTown::select(
            'id',
            'name',
            'number',
            'file',
            'file_name'
        )
            ->where('object_id', $objectModel->id);
    }

    public function store(ParameterTownFileDto $dto): ParameterTown
    {
        return ParameterTown::create($dto->toArray());
    }

    public function update(ParameterTown $parameterTown, ParameterTownFileDto $dto): void
    {
        $parameterTown->update($dto->toArray());
    }
}
