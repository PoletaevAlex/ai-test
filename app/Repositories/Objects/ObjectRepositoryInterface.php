<?php
declare(strict_types=1);

namespace App\Repositories\Objects;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Design\UpdateDesignDataBankDto;
use App\Dto\Objects\Information\ParameterTownDto;
use App\Dto\Objects\Information\UpdateDataBankDto;
use App\Dto\Objects\ObjectDto;
use App\Dto\Objects\UpdateUserDataDto;
use App\Models\Objects\ObjectModel;
use Illuminate\Pagination\LengthAwarePaginator;

interface ObjectRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function getList(): array;

    public function store(ObjectDto $dto): ObjectModel;

    public function update(ObjectModel $objectModel, ParameterTownDto|ObjectDto|UpdateUserDataDto $dto): void;
    public function updateTzkDataBank(ObjectModel $objectModel, UpdateDataBankDto $dto): void;
    public function getTzkDataBank(ObjectModel $objectModel): array;
    public function updateDesignDataBank(ObjectModel $objectModel, UpdateDesignDataBankDto $dto): void;
    public function getDesignDataBank(ObjectModel $objectModel): array;
    public function getCostCard(ObjectModel $objectModel): array;
}
