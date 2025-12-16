<?php

declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\TepReferenceBooks\TepReferenceBookDto;
use App\Models\Objects\Information\TepObject;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

interface TepObjectRepositoryInterface
{
    public function update(TepObject $tepObject, TepReferenceBookDto $dto): void;

    public function store(ObjectModel $objectModel, TepReferenceBookDto $dto): TepObject|Model;

    public function datatableBuilder(ObjectModel $objectModel): Builder;

    public function getByAddress(string $address): ?TepObject;
}
