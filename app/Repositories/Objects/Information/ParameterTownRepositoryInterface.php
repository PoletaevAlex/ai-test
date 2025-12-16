<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Information\ParameterTownFileDto;
use App\Models\Objects\Information\ParameterTown;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface ParameterTownRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel): Builder;

    public function store(ParameterTownFileDto $dto): ParameterTown;

    public function update(ParameterTown $parameterTown, ParameterTownFileDto $dto): void;


}
