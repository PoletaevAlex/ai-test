<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Design\DesignStatusTzkDto;
use App\Models\Objects\Design\DesignStatusTzk;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface DesignStatusTzkRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel, bool $draft): Builder;

    public function store(DesignStatusTzkDto $dto, ObjectModel $objectModel): DesignStatusTzk;

    public function update(DesignStatusTzk $designStatusTzk, DesignStatusTzkDto $dto): void;

    public function findByObject(ObjectModel $objectModel): Collection;
}
