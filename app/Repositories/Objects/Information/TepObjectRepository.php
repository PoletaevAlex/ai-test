<?php

declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\TepReferenceBooks\TepReferenceBookDto;
use App\Models\Objects\Information\TepObject;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TepObjectRepository implements TepObjectRepositoryInterface
{
    public function update(TepObject $tepObject, TepReferenceBookDto $dto): void
    {
        $tepObject->update($dto->toArray());
    }

    public function store(ObjectModel $objectModel, TepReferenceBookDto $dto): TepObject|Model
    {
        return $objectModel
            ->tepObject()
            ->create($dto->toArray());
    }

    public function datatableBuilder(ObjectModel $objectModel): Builder
    {
        return TepObject::
            select('id', 'address', 'parameters', 'number')
            ->where('object_id', $objectModel->id);
    }

    public function getByAddress(string $address): ?TepObject
    {
        return TepObject::where('address', $address)->first();
    }
}
