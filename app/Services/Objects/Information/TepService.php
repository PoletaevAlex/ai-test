<?php

declare(strict_types=1);

namespace App\Services\Objects\Information;

use App\Dto\BaseTableDto;
use App\Dto\TepReferenceBooks\TepReferenceBookDto;
use App\Models\Objects\Information\TepObject;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Information\TepObjectRepositoryInterface;
use App\Repositories\TepReferenceBooks\TepReferenceBookRepositoryInterface;
use App\Services\TepReferenceBooks\TepReferenceBookService;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Facades\DataTables;

class TepService
{
    public function __construct(
        protected TepObjectRepositoryInterface $repository,
        protected TepReferenceBookService $referenceBookService
    )
    {}

    public function store(ObjectModel $objectModel, TepReferenceBookDto $dto): void
    {
        $this->referenceBookService->saveByName($dto);
        $currentTep = $this->repository->getByAddress($dto->address);
        if ($currentTep !== null) {
            $this->repository->update($currentTep, $dto);
            return;
        }
        $this->repository->store($objectModel, $dto);
    }

    public function datatable(ObjectModel $objectModel, BaseTableDto $dto)
    {
        $query = $this->repository->datatableBuilder($objectModel);
        return DataTables::eloquent($query)
            ->setTransformer(function (TepObject $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($dto) {
                if ($dto->search !== null) {
                    $query->where(function (Builder $query) use ($dto) {
                        $query->where('address', 'ilike', prepare_keyword($dto->search))
                            ->orWhereRaw("parameter->>'name' ilike ?", [prepare_keyword($dto->search)])
                            ->orWhereRaw("parameter->>'value' ilike ?", [prepare_keyword($dto->search)]);
                    });
                }
            });
    }

    public function deleteParameter(TepObject $tepObject, int $parameterId): void
    {
        $parameters = $tepObject->parameters;
        $index = array_search($parameterId, array_column($parameters, 'id'));
        if (count($parameters) === 1 && $index >= 0) {
            $tepObject->delete();
            return;
        }
        unset($parameters[$index]);
        $tepObject->parameters = array_values($parameters);
        $tepObject->save();
    }
}
