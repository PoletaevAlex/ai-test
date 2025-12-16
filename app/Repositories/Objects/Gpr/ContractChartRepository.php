<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Gpr;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Gpr\ContractChartDto;
use App\Dto\Objects\Gpr\GanttDateDto;
use App\Models\Objects\Gpr\ContractChart;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContractChartRepository implements ContractChartRepositoryInterface, GanttRepositoryInterface
{
    public function store(ObjectModel $objectModel, ContractChartDto $dto): ContractChart
    {
        return ContractChart::create(array_merge($dto->toArray(), ['object_id' => $objectModel->id]));
    }

    public function update(ContractChart $contractChart, ContractChartDto $dto): void
    {
        $contractChart->update($dto->toArray());
    }

    public function getSection(ObjectModel $objectModel)
    {
        return ContractChart::select('id', 'name', 'parent_id', 'order')
            ->orderByRaw('"parent_id" IS NOT NULL')
            ->orderBy('order')
            ->orderBy('id')
            ->where('object_id', $objectModel->id)->get();
    }

    public function getListBar(ObjectModel $objectModel)
    {
        return ContractChart::select('id','name', 'parent_id', 'cost',
           'start_time','end_time', 'real_start','real_end'
        )
            ->orderByRaw('"parent_id" IS NOT NULL')
            ->orderBy('order')
            ->orderBy('id')
            ->where('object_id', $objectModel->id)->get();
    }

    public function saveDate(int $id, GanttDateDto $dto): void
    {
        ContractChart::findOrFail($id)->update($dto->toArray());
    }

    public function findByName(ObjectModel $objectModel, string $slug): ?ContractChart
    {
        $charts = ContractChart::where('object_id', $objectModel->id)->get();
        return $charts->first(function (ContractChart $chart) use ($slug) {
            return Str::slug($chart->name, '_') === $slug;
        });
    }
}
