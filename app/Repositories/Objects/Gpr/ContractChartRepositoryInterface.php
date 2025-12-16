<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Gpr;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Gpr\ContractChartDto;
use App\Models\Objects\Gpr\ContractChart;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface ContractChartRepositoryInterface
{
    public function store(ObjectModel $objectModel, ContractChartDto $dto): ContractChart;

    public function update(ContractChart $contractChart, ContractChartDto $dto): void;
    public function findByName(ObjectModel $objectModel, string $name): ?ContractChart;
}
