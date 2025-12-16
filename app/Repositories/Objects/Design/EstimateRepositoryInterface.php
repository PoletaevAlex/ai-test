<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Design\EstimateDto;
use App\Models\Objects\Design\Estimate;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface EstimateRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel, bool $draft): Builder;

    public function store(EstimateDto $dto, ObjectModel $objectModel): Estimate;

    public function update(Estimate $estimate, EstimateDto $dto): void;
    public function getCleanParents(ObjectModel $objectModel): Collection;
    public function cleanCostData(ObjectModel $objectModel): void;
}
