<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Design\EstimateDto;
use App\Enums\Objects\Design\DefaultStatusEnum;
use App\Models\Objects\Design\CipherModel;
use App\Models\Objects\Design\Estimate;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class EstimateRepository implements EstimateRepositoryInterface, CipherLogicInterface, IsFileUsedRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel, bool $draft): Builder
    {
        return Estimate::select('*')
            ->addSelect(DB::raw('COALESCE(parent_id, id) as group'))
            ->where('draft', $draft)
            ->where('object_id', $objectModel->id);
    }

    public function store(EstimateDto $dto, ObjectModel $objectModel): Estimate
    {
        return Estimate::create(array_merge($dto->toArray(), ['object_id' => $objectModel->id]));
    }

    public function update(Estimate $estimate, EstimateDto $dto): void
    {
        $estimate->update($dto->toArray());
    }

    private function builderParent(CipherModel $estimate)
    {
        $estimate = $estimate->fresh();
        return Estimate::where('object_id', $estimate->object_id)
            ->where('id', '<>', $estimate->id)
            ->where('cipher', 'like', sprintf("%%%s%%", $estimate->short_cipher))
            ->where('part', $estimate->part)
            ->where('draft', $estimate->draft);
    }

    public function getElementByCipher(CipherModel $estimate): Collection
    {
        return $this->builderParent($estimate)->get();
    }

    public function updateParent(CipherModel $estimate): void
    {
        $this->builderParent($estimate)
            ->update([
                'parent_id' => $estimate->id
            ]);
    }

    public function isFileUsed(CipherModel $estimate, string $path): bool
    {
        return Estimate::where('object_id', $estimate->object_id)
            ->where('cipher', 'like', sprintf("%%%s%%", $estimate->short_cipher))
            ->where('part', $estimate->part)
            ->where('id', '<>', $estimate->id)
            ->where(function ($query) use ($path) {
                $query->where('file_path', $path)
                    ->orWhere('file_remark_path', $path);
            })
            ->exists();
    }

    public function getCleanParents(ObjectModel $objectModel): Collection
    {
        return Estimate::where('object_id', $objectModel->id)
            ->where('draft', false)
            ->where('parent_id', null)
            ->get();
    }

    public function cleanCostData(ObjectModel $objectModel): void
    {
        Estimate::where('object_id', $objectModel->id)
            ->update([
                'contract_cost' => null,
                'estimate_cost' => null,
                'difference_ratio' => null,
            ]);
        ;
    }
}
